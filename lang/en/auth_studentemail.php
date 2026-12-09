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
 * Language strings for auth_studentemail.
 *
 * @package    auth_studentemail
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allow_email_username'] = 'Allow login with full college email address';
$string['allow_email_username_desc'] = 'When enabled, students can type their full college email address (stu0001@students.college.edu.au) as the Moodle username field. The plugin looks up the matching Moodle account from the provisioned email database. When disabled, students must use their Moodle username.';
$string['auth_studentemail_noext'] = 'IMAP authentication is unavailable (PHP imap extension missing). Contact your site administrator.';
$string['auth_studentemailfailed'] = 'Login failed. Please check your email address and password.';
$string['demo_notice'] = '<strong>Demo mode is on in Student Email Manager.</strong> Students sign in with their provisioned student email (or Moodle username) and their demo mailbox password, checked against the built-in demo mail server. The IMAP settings below are ignored and the PHP imap extension is not needed until demo mode is turned off.';
$string['imap_encryption'] = 'Encryption';
$string['imap_encryption_desc'] = 'How to encrypt the connection. SSL is strongly recommended. STARTTLS upgrades a plain connection to encrypted. None sends credentials in plain text — only use on a private network.';
$string['imap_encryption_none'] = 'None — plain text (insecure, not recommended)';
$string['imap_encryption_ssl'] = 'SSL — encrypted from the start (port 993)';
$string['imap_encryption_tls'] = 'STARTTLS — upgrade to encrypted (port 143)';
$string['imap_host'] = 'IMAP Host';
$string['imap_host_desc'] = 'Hostname or IP of your IMAP server. For cPanel servers this is usually the same as the cPanel/server hostname (e.g. mail.college.edu.au). Separate multiple hosts with commas — they are tried in order.';
$string['imap_novalidate'] = 'Skip SSL certificate validation';
$string['imap_novalidate_desc'] = 'Enable this <strong>only</strong> if login fails with SSL certificate errors. Most modern cPanel servers use a valid Let\'s Encrypt certificate — leave this <strong>OFF</strong> in that case. Only enable it if your server uses a self-signed certificate or the certificate hostname does not match the IMAP hostname. The connection is still encrypted either way — only the certificate identity check is skipped.';
$string['imap_port'] = 'Port';
$string['imap_port_desc'] = '993 for SSL (recommended), 143 for STARTTLS or unencrypted, 110 for POP3.';
$string['imap_timeout'] = 'Connection timeout (seconds)';
$string['imap_timeout_desc'] = 'How long to wait for the IMAP server to respond before giving up. Default: 10 seconds. Lower this if login appears to hang.';
$string['imap_type'] = 'Server Type';
$string['imap_type_desc'] = 'The protocol to use. Choose IMAP for standard email. POP3 and NNTP are supported for compatibility but IMAP is strongly recommended.';
$string['imap_type_imap'] = 'IMAP (recommended)';
$string['imap_type_nntp'] = 'NNTP';
$string['imap_type_pop3'] = 'POP3';
$string['noext_warning'] = 'The PHP imap extension is not installed on this server. IMAP authentication will not work until it is installed. On Ubuntu/Debian: <code>apt install php-imap &amp;&amp; systemctl restart apache2</code>. On cPanel servers it is typically already enabled.';
$string['plugindescription'] = 'Authenticates users against an IMAP mail server. Incorporates the full official moodlehq/moodle-auth_imap feature set (multi-host, imap/pop3/nntp, SSL/TLS) and extends it with Student Email Manager integration: students can log in with their provisioned college email address and mailbox password, with an active-account status gate. Staff and admins fall through to direct IMAP mode (or the next auth plugin).';
$string['pluginname'] = 'Student Email (IMAP)';
$string['privacy:metadata:imap'] = 'To sign a student in, their mailbox address and password are sent to the site\'s IMAP mail server to be checked. In demo mode they are checked against Student Email Manager\'s built-in demo mail server instead.';
$string['privacy:metadata:imap:email'] = 'The student\'s mailbox address or username.';
$string['privacy:metadata:imap:password'] = 'The password typed at sign-in.';
$string['provisioned_mode'] = 'Enable Student Email Manager integration';
$string['provisioned_mode_desc'] = 'When enabled, the plugin checks the local_studentemail_accounts table first. If the student has a provisioned college email, their college email address is used as the IMAP username (not their Moodle username). Recommended — leave this ON when using both plugins together.';
$string['require_active'] = 'Block suspended and archived accounts';
$string['require_active_desc'] = 'When enabled (recommended), IMAP login is rejected for students whose provisioned email account has a status of "suspended" or "archived" — even if they supply the correct password. This ensures that students removed from the RTO are locked out of Moodle login immediately.';
$string['settings_connection'] = 'IMAP Server';
$string['settings_connection_desc'] = 'Connection details for the IMAP server. Multiple servers can be specified as a comma-separated list — they are tried in order until one accepts the credentials. These settings mirror the official Moodle auth_imap plugin.';
$string['settings_provisioned'] = 'Student Email Manager Integration';
$string['settings_provisioned_desc'] = 'When enabled, the plugin first looks up the student\'s provisioned college email address from the Student Email Manager (local_studentemail) database and uses that email as the IMAP credential. If no provisioned record is found the plugin falls back to direct IMAP using the Moodle username.';
$string['strip_domain'] = 'Strip @domain from username';
$string['strip_domain_desc'] = 'When enabled, if the user types john.smith@college.edu.au the "@college.edu.au" suffix is removed before the username is passed to IMAP (i.e. IMAP receives "john.smith"). Enable this when your IMAP server expects bare usernames rather than full email addresses. Leave disabled for cPanel (cPanel expects the full email address).';
$string['unlock_required'] = 'Student Email sign-in needs <strong>{$a} LMS Labs credits</strong> to activate. Visit <a href="https://lms-labs.com" target="_blank">lms-labs.com</a> to unlock this plugin. Demo mode in Student Email Manager works without unlocking.';
