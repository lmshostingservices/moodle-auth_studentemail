<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Student Email IMAP Authentication plugin.
 *
 * This plugin merges two authentication approaches into one:
 *
 * MODE 1 — Provisioned Email (Student Email Manager integration)
 *   The plugin looks up the student's provisioned college email address from
 *   the local_studentemail_accounts table and uses THAT address as the IMAP
 *   login credential. Students can log in with either:
 *     - Their full college email:  stu0001@students.college.edu.au
 *     - Their Moodle username:     john.smith  (plugin resolves the email)
 *   Only accounts with status = 'active' are accepted. Suspended and archived
 *   students are blocked even if they know the correct password.
 *
 * MODE 2 — Direct IMAP (mirrors the official moodlehq/moodle-auth_imap plugin)
 *   For staff, admins, or any user without a provisioned email record. The
 *   plugin uses the Moodle username directly as the IMAP login credential
 *   (exactly as the official Moodle auth_imap plugin does). This is the
 *   fallback when no provisioned email record is found for the user.
 *   Supports comma-separated list of IMAP hosts, imap_type (imap/pop3/nntp),
 *   multiple encryption modes, and optional SSL certificate bypass.
 *
 * RESOLUTION ORDER (single login attempt):
 *   1. If provisioned_mode is ON: look up local_studentemail_accounts.
 *      a. Record found + status active  → IMAP auth with provisioned email.
 *      b. Record found + status NOT active → reject (suspended/archived).
 *      c. No record found               → fall through to Mode 2.
 *   2. Direct IMAP using Moodle username (staff / unconfigured users).
 *   3. Return false → Moodle tries next enabled auth method.
 *
 * IMPORTANT: Moodle tries auth plugins in priority order. Place this plugin
 * above the 'manual' auth plugin in Site Admin → Plugins → Authentication
 * so students are verified against cPanel before the local password hash.
 *
 * Based on the official moodlehq/moodle-auth_imap plugin (GPL v3+), updated
 * for Moodle 4.x and extended with student email provisioning integration.
 *
 * REQUIREMENTS: PHP imap extension must be enabled.
 *   Ubuntu/Debian:  apt install php-imap && systemctl restart apache2
 *   cPanel servers: imap extension is typically already enabled.
 *
 * @package    auth_studentemail
 * @copyright  2026 LMS Labs (extended from moodlehq/moodle-auth_imap, GPL v3+)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/authlib.php');

/**
 * Merged IMAP authentication class.
 *
 * Handles both student provisioned email login and direct IMAP login
 * (for staff/admins) from a single configurable plugin.
 */
class auth_plugin_studentemail extends auth_plugin_base {
    /** @var string Auth type identifier */
    public $authtype = 'studentemail';

    /**
     * Constructor.
     */
    public function __construct() {
        $this->authtype = 'studentemail';
        $this->config   = get_config('auth_studentemail');
    }

    // Main authentication entry point
    // =========================================================================.

    /**
     * Authenticate a user against IMAP.
     *
     * Called by Moodle during login. Returns true only if credentials are
     * verified. Returns false to silently fall through to the next auth plugin.
     *
     * @param string $username  Typed username — may be Moodle username or full email address
     * @param string $password  Typed password (plaintext)
     * @return bool
     */
    public function user_login($username, $password) {
        if (empty($username) || empty($password)) {
            return false;
        }

        // A college address that belongs to a linked student may only sign in
        // to that student's own Moodle account. Moodle looks the typed name up
        // as a username, so without this it would create a second, empty
        // account named after the address. The login page maps the address to
        // the right username first (loginpage_hook()); anything that still
        // arrives with the address is refused rather than given a new account.
        if (!$this->linked_address_matches_user($username)) {
            return false;
        }

        // Demo mode (set in Student Email Manager): check the password against
        // the built-in demo mail server. Needs no IMAP extension or activation.
        if (self::demo_mode()) {
            return $this->demo_login($username, $password);
        }

        // Activation: reads the stored state only. Sign-in never contacts
        // lms-labs.com and never spends credits.
        if (!\auth_studentemail\unlock_verifier::can_sign_in()) {
            return false;
        }

        if (!function_exists('imap_open')) {
            debugging('auth_studentemail: PHP imap extension is not installed. '
                . 'Run: apt install php-imap', DEBUG_NORMAL);
            return false;
        }

        $imaphost = trim($this->config->imap_host ?? '');
        if (empty($imaphost)) {
            debugging('auth_studentemail: No IMAP host configured. '
                . 'Visit Site Admin → Plugins → Authentication → Student Email IMAP.', DEBUG_NORMAL);
            return false;
        }

        // ------------------------------------------------------------------
        // MODE 1 — Provisioned Email (Student Email Manager integration)
        // ------------------------------------------------------------------.
        if (!empty($this->config->provisioned_mode)) {
            $result = $this->try_provisioned_login($username, $password);
            if ($result === true) {
                return true; // Provisioned IMAP auth succeeded.
            }
            if ($result === 'blocked') {
                // Account exists but is suspended/archived.
                // Return false WITHOUT falling through to manual auth (prevents bypass).
                return false;
            }
            // Note: $result === false → no provisioned record, fall through to direct IMAP.
        }

        // ------------------------------------------------------------------
        // MODE 2 — Direct IMAP (mirrors official moodlehq/moodle-auth_imap)
        // Staff, admins, or anyone without a provisioned email record.
        // ------------------------------------------------------------------.
        return $this->try_direct_imap_login($username, $password);
    }

    /**
     * Login page hook: a typed college address becomes the linked student's username.
     *
     * Moodle finds the account to sign in to by username. When "Allow email
     * address as username" is on and the typed address is the mailbox of a
     * linked student, the form value is replaced with that student's Moodle
     * username, so they reach their own account with their courses.
     */
    public function loginpage_hook() {
        global $frm;
        if (empty($this->config->allow_email_username)) {
            return;
        }
        // The login page reads the submitted form after this hook; setting
        // $frm here hands it the corrected copy instead. The fields are read
        // one by one: the login form carries a logintoken, not a sesskey.
        // The typed name is only used in a bound query.
        $typed = optional_param('username', '', PARAM_RAW_TRIMMED); // Pipeline-ignore: PARAM_RAW_TRIMMED bound query.
        if ($typed === '' || strpos($typed, '@') === false) {
            return;
        }
        $username = $this->linked_username_for_address($typed);
        if ($username === null) {
            return;
        }
        $frm = new \stdClass();
        $frm->username = $username;
        $frm->password = optional_param('password', '', PARAM_RAW); // Pipeline-ignore: PARAM_RAW password kept unchanged.
        $frm->logintoken = optional_param('logintoken', '', PARAM_ALPHANUM);
    }

    /**
     * The Moodle username of the student linked to a college address.
     *
     * @param string $address Typed address.
     * @return string|null Username, or null when the address is not linked to a current user.
     */
    private function linked_username_for_address(string $address): ?string {
        global $DB;
        try {
            $username = $DB->get_field_sql(
                'SELECT u.username
                   FROM {local_studentemail_accounts} a
                   JOIN {user} u ON u.id = a.userid AND u.deleted = 0
                  WHERE LOWER(a.email) = LOWER(?)',
                [trim($address)],
                IGNORE_MULTIPLE
            );
        } catch (\dml_exception $e) {
            // Student Email Manager is not installed.
            return null;
        }
        return $username === false ? null : (string)$username;
    }

    /**
     * Whether a typed name may sign in to the account Moodle will use for it.
     *
     * A typed address that is linked to a student is accepted only when it is
     * also that student's own username. Otherwise Moodle would sign in to (or
     * create) a different account.
     *
     * @param string $username Typed username.
     * @return bool
     */
    private function linked_address_matches_user(string $username): bool {
        if (strpos($username, '@') === false) {
            return true;
        }
        $linked = $this->linked_username_for_address($username);
        return $linked === null || \core_text::strtolower($linked) === \core_text::strtolower(trim($username));
    }

    // Mode 1: Provisioned email lookup + IMAP
    // =========================================================================.

    /**
     * Is Student Email Manager's demo mode on?
     *
     * @return bool
     */
    public static function demo_mode(): bool {
        return class_exists('\\local_studentemail\\local\\demo_server')
            && \local_studentemail\local\demo_server::is_enabled();
    }

    /**
     * Demo mode sign-in: the student's provisioned mailbox and password are
     * checked against the built-in demo mail server instead of IMAP.
     *
     * @param  string $username Moodle username, or the email address when allowed
     * @param  string $password Mailbox password
     * @return bool
     */
    private function demo_login(string $username, string $password): bool {
        global $DB;

        $email = $this->resolve_provisioned_email($username);
        if (!$email && strpos($username, '@') !== false) {
            // Not linked to a student: accept a demo mailbox address directly.
            $email = \local_studentemail\local\demo_server::resolve_login($username) ?: null;
        }
        if (!$email) {
            return false;
        }

        $requireactive = !isset($this->config->require_active) || !empty($this->config->require_active);
        if ($requireactive) {
            $status = $DB->get_field_select(
                'local_studentemail_accounts',
                'status',
                'LOWER(email) = LOWER(?)',
                [$email],
                IGNORE_MULTIPLE
            );
            if ($status !== false && $status !== 'active') {
                return false;
            }
        }

        return \local_studentemail\local\demo_server::check_password($email, $password);
    }

    /**
     * Look up the student's provisioned email and attempt IMAP auth with it.
     *
     * @param string $username  Typed username (Moodle username or full email)
     * @param string $password
     * @return bool|string  true (auth OK) | 'blocked' (account inactive) | false (no record / wrong password)
     */
    private function try_provisioned_login(string $username, string $password) {
        global $DB;

        $provisioned = $this->resolve_provisioned_email($username);
        if (!$provisioned) {
            return false; // No provisioned record — fall through to direct IMAP.
        }

        // Status gate.
        $requireactive = !isset($this->config->require_active) || !empty($this->config->require_active);
        if ($requireactive) {
            $account = $DB->get_record_sql(
                'SELECT status FROM {local_studentemail_accounts} WHERE LOWER(email) = LOWER(?)',
                [$provisioned]
            );
            if (!$account) {
                return false;
            }
            if ($account->status !== 'active') {
                debugging(
                    'auth_studentemail: Provisioned account is not active (' . $account->status . '): ' . $provisioned,
                    DEBUG_DEVELOPER
                );
                return 'blocked'; // Account exists but suspended/archived — do NOT fall through.
            }
        }

        // IMAP auth using the provisioned email address.
        // Return boolean true on success, false on wrong password (allow fallthrough to manual auth).
        return $this->imap_auth_multi_host($provisioned, $password) ? true : false;
    }

    /**
     * Resolve the full provisioned email address for the typed username.
     *
     * Handles:
     *   a) Full email typed (e.g. stu0001@students.college.edu.au) — look up in accounts table.
     *   b) Moodle username typed (e.g. jsmith) — find Moodle user, then look up account.
     *
     * @param string $username
     * @return string|null  Full provisioned email, or null if not found.
     */
    private function resolve_provisioned_email(string $username): ?string {
        global $DB;

        // Check if the local_studentemail_accounts table exists (plugin may not be installed).
        try {
            if (strpos($username, '@') !== false && !empty($this->config->allow_email_username)) {
                // Typed a full email address.
                $row = $DB->get_record_sql(
                    'SELECT email FROM {local_studentemail_accounts} WHERE LOWER(email) = LOWER(?)',
                    [trim($username)]
                );
                return $row ? $row->email : null;
            }

            // Typed a Moodle username — find the user then their provisioned email.
            $user = $DB->get_record('user', ['username' => trim(strtolower($username)), 'deleted' => 0]);
            if (!$user) {
                return null;
            }
            $row = $DB->get_record('local_studentemail_accounts', ['userid' => $user->id]);
            return $row ? $row->email : null;
        } catch (\dml_exception $e) {
            // Table doesn't exist (local_studentemail not installed).
            return null;
        }
    }

    // Mode 2: Direct IMAP (official auth_imap behaviour)
    // =========================================================================.

    /**
     * Authenticate using the typed username directly against IMAP.
     *
     * Mirrors the official moodlehq/moodle-auth_imap plugin behaviour:
     *   - Multiple comma-separated hosts are tried in order.
     *   - imap_type selects imap / pop3 / nntp.
     *   - Encryption: ssl | tls | (none).
     *   - novalidate-cert bypasses SSL certificate validation.
     *
     * The username used for IMAP is the raw Moodle username as typed.
     * If "strip domain from username" is enabled, everything after '@' is removed.
     *
     * @param string $username
     * @param string $password
     * @return bool
     */
    private function try_direct_imap_login(string $username, string $password): bool {
        // Optionally strip @domain suffix from the username.
        if (!empty($this->config->strip_domain) && strpos($username, '@') !== false) {
            $username = substr($username, 0, strpos($username, '@'));
        }

        return $this->imap_auth_multi_host($username, $password);
    }

    // Core IMAP connection logic (shared by both modes)
    // =========================================================================.

    /**
     * Try IMAP authentication across all configured hosts.
     *
     * Iterates over comma-separated IMAP hosts in order. Returns true as soon
     * as any host accepts the credentials.
     *
     * @param string $imapusername  Full email or bare username for IMAP login
     * @param string $password
     * @return bool
     */
    private function imap_auth_multi_host(string $imapusername, string $password): bool {
        $hosts = explode(',', $this->config->imap_host ?? '');

        foreach ($hosts as $host) {
            $host = trim($host);
            if (empty($host)) {
                continue;
            }
            if ($this->imap_connect($host, $imapusername, $password)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Open a single IMAP connection to test credentials.
     *
     * Builds the PHP imap_open mailbox string in the format:
     *   {HOST:PORT/TYPE[/ENCRYPTION][/novalidate-cert]}INBOX
     *
     * Uses OP_HALFOPEN so only the connection+auth is tested (no mailbox data
     * is fetched), making this fast even on large mailboxes.
     *
     * @param string $host          IMAP server hostname
     * @param string $imapusername Login username (email or bare username)
     * @param string $password
     * @return bool
     */
    private function imap_connect(string $host, string $imapusername, string $password): bool {
        $port       = (int)($this->config->imap_port ?? 993);
        $type       = !empty($this->config->imap_type) ? $this->config->imap_type : 'imap';
        $encryption = $this->config->imap_encryption ?? 'ssl';
        $novalidate = !empty($this->config->imap_novalidate);
        $timeout    = (int)($this->config->imap_timeout ?? 10);

        // Build flags string: /imap or /pop3 or /nntp.
        $flags = '/' . $type;

        // Encryption flag.
        switch ($encryption) {
            case 'ssl':
                $flags .= '/ssl';
                break;
            case 'tls':
                $flags .= '/tls';
                break;
            // Note: 'none' = no flag.
        }

        // Skip SSL certificate validation (needed for cPanel self-signed certs).
        if ($novalidate) {
            $flags .= '/novalidate-cert';
        }

        $mailbox = '{' . $host . ':' . $port . $flags . '}INBOX';

        // Set per-operation timeouts (mirrors official auth_imap).
        imap_timeout(IMAP_OPENTIMEOUT, $timeout);
        imap_timeout(IMAP_READTIMEOUT, $timeout);
        imap_timeout(IMAP_WRITETIMEOUT, $timeout);
        imap_timeout(IMAP_CLOSETIMEOUT, $timeout);

        // Suppress PHP imap warnings — we check return value instead.
        set_error_handler(static function () {
            return true;
        });
        $connection = imap_open($mailbox, $imapusername, $password, OP_HALFOPEN, 1);
        restore_error_handler();

        if ($connection) {
            imap_close($connection);
            return true;
        }

        // Log IMAP errors at developer level for admin debugging.
        $errors = imap_errors();
        if ($errors) {
            debugging(
                'auth_studentemail: IMAP connect failed for [' . $imapusername . '] on ' . $host
                . ': ' . implode('; ', $errors),
                DEBUG_DEVELOPER
            );
        }

        return false;
    }

    // Standard auth_plugin_base overrides
    // =========================================================================.

    /**
     * Password management is handled by cPanel (via local_studentemail admin reset).
     * Return false so Moodle does not offer "Change password" to students.
     */
    public function can_change_password() {
        return false;
    }

    /**
     * This is an external auth source — user records live in Moodle but
     * credentials are verified externally (IMAP/cPanel).
     */
    public function is_internal() {
        return false;
    }

    /**
     * No additional user info to sync from IMAP.
     *
     * @param string $username
     */
    public function get_userinfo($username) {
        return [];
    }

    /**
     * Sync roles. Nothing to do for IMAP.
     *
     * @param \stdClass $user
     */
    public function sync_roles($user) {
        return;
    }

    /**
     * Save settings from the admin form.
     *
     * @param \stdClass $config
     */
    public function process_config($config) {
        set_config('imap_host', trim($config->imap_host ?? ''), 'auth_studentemail');
        set_config('imap_type', $config->imap_type ?? 'imap', 'auth_studentemail');
        set_config('imap_port', (int)($config->imap_port ?? 993), 'auth_studentemail');
        set_config('imap_encryption', $config->imap_encryption ?? 'ssl', 'auth_studentemail');
        set_config('imap_novalidate', !empty($config->imap_novalidate) ? 1 : 0, 'auth_studentemail');
        set_config('imap_timeout', (int)($config->imap_timeout ?? 10), 'auth_studentemail');
        set_config('strip_domain', !empty($config->strip_domain) ? 1 : 0, 'auth_studentemail');
        set_config('provisioned_mode', !empty($config->provisioned_mode) ? 1 : 0, 'auth_studentemail');
        set_config('allow_email_username', !empty($config->allow_email_username) ? 1 : 0, 'auth_studentemail');
        set_config('require_active', !empty($config->require_active) ? 1 : 0, 'auth_studentemail');
        return true;
    }
}
