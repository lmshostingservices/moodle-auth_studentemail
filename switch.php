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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Switch linked students to Student Email sign-in.
 *
 * Moodle only asks an account's own authentication method to check its
 * password, so students linked to a mailbox in Student Email Manager sign in
 * with their mailbox password only once their account uses this method. This
 * page lists them and switches them after the administrator confirms.
 * Site administrators are never switched.
 *
 * @package    auth_studentemail
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$action = optional_param('action', '', PARAM_ALPHA);

require_login();
admin_externalpage_setup('auth_studentemail_switch');
$PAGE->set_heading(get_string('switch_title', 'auth_studentemail'));

$url = new moodle_url('/auth/studentemail/switch.php');
$dbman = $DB->get_manager();
$haslocal = $dbman->table_exists('local_studentemail_accounts');

/**
 * Linked, active students whose account uses another manual-style method.
 *
 * @return array user records (id, username, firstname, lastname, auth, email)
 */
function auth_studentemail_switch_candidates(): array {
    global $DB;
    $fields = 'u.id, u.username, u.firstname, u.lastname, u.firstnamephonetic, u.lastnamephonetic,'
        . ' u.middlename, u.alternatename, u.auth, a.email';
    $users = $DB->get_records_sql(
        "SELECT {$fields}
           FROM {local_studentemail_accounts} a
           JOIN {user} u ON u.id = a.userid
          WHERE u.deleted = 0 AND a.status = :active AND u.auth <> :auth
       ORDER BY u.lastname, u.firstname",
        ['active' => 'active', 'auth' => 'studentemail']
    );
    return array_filter($users, function ($user) {
        return !is_siteadmin($user->id) && in_array($user->auth, ['manual', 'email'], true);
    });
}

if (!$haslocal) {
    echo $OUTPUT->header();
    echo $OUTPUT->notification(get_string('switch_nolocal', 'auth_studentemail'), 'info');
    echo $OUTPUT->footer();
    die();
}

if ($action === 'confirm' && confirm_sesskey()) {
    $count = count(auth_studentemail_switch_candidates());
    $yes = new single_button(
        new moodle_url($url, ['action' => 'switch', 'sesskey' => sesskey()]),
        get_string('switch_button', 'auth_studentemail', $count),
        'post'
    );
    echo $OUTPUT->header();
    echo $OUTPUT->confirm(get_string('switch_confirm', 'auth_studentemail', $count), $yes, $url);
    echo $OUTPUT->footer();
    die();
}

if ($action === 'switch' && data_submitted() && confirm_sesskey()) {
    $count = 0;
    foreach (auth_studentemail_switch_candidates() as $user) {
        $DB->set_field('user', 'auth', 'studentemail', ['id' => $user->id]);
        \core\event\user_updated::create_from_userid($user->id)->trigger();
        $count++;
    }
    redirect($url, get_string('switch_done', 'auth_studentemail', $count), null, \core\output\notification::NOTIFY_SUCCESS);
}

$candidates = auth_studentemail_switch_candidates();
$rows = [];
foreach ($candidates as $user) {
    $rows[] = [
        'fullname' => fullname($user),
        'username' => $user->username,
        'email' => $user->email,
        'auth' => get_string('pluginname', 'auth_' . $user->auth),
    ];
}

$enabled = is_enabled_auth('studentemail');
$data = [
    'intro' => get_string('switch_intro', 'auth_studentemail'),
    'enabled' => $enabled,
    'manageauthurl' => (new moodle_url('/admin/settings.php', ['section' => 'manageauths']))->out(false),
    'hasrows' => !empty($rows),
    'count' => count($rows),
    'rows' => $rows,
    'actionurl' => $url->out(false),
    'sesskey' => sesskey(),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('auth_studentemail/switch', $data);
echo $OUTPUT->footer();
