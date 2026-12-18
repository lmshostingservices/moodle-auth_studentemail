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

$string['activation_heading'] = 'LMS Labs activation';
$string['activation_heading_desc'] = 'Student Email sign-in needs a one-time activation for this site. A Moodle Marketplace purchase includes it, so there is nothing more to pay: enter the Site ID and API key of this site from lms-labs.com (or use LMS Labs Central Config), then open the <a href="{$a}">Activation page</a> and press Unlock. Without a Marketplace purchase the same page shows the one-time LMS Labs credit price, and credits are only spent after you confirm it. Nothing is ever charged automatically.';
$string['allow_email_username'] = 'Allow login with full college email address';
$string['allow_email_username_desc'] = 'When enabled, students can type their full college email address (stu0001@students.college.edu.au) as the Moodle username field. The plugin looks up the matching Moodle account from the provisioned email database. When disabled, students must use their Moodle username.';
$string['apikey'] = 'LMS Labs API key';
$string['apikey_desc'] = 'The API key of this Moodle site at lms-labs.com. It is only sent to lms-labs.com to check and activate the plugin.';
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
$string['siteid'] = 'LMS Labs Site ID';
$string['siteid_desc'] = 'The Site ID of this Moodle site at lms-labs.com. Not needed when LMS Labs Central Config is installed and set up.';
$string['strip_domain'] = 'Strip @domain from username';
$string['strip_domain_desc'] = 'When enabled, if the user types john.smith@college.edu.au the "@college.edu.au" suffix is removed before the username is passed to IMAP (i.e. IMAP receives "john.smith"). Enable this when your IMAP server expects bare usernames rather than full email addresses. Leave disabled for cPanel (cPanel expects the full email address).';
$string['switch_button'] = 'Switch {$a} students to Student Email sign-in';
$string['switch_confirm'] = 'Switch {$a} linked students to Student Email sign-in? From then on they sign in with their college email password instead of their Moodle password. You can change any account back on its profile page.';
$string['switch_done'] = '{$a} students now use Student Email sign-in.';
$string['switch_intro'] = 'Moodle asks only an account\'s own authentication method to check its password. Students linked to a mailbox in Student Email Manager can sign in with their mailbox password once their account uses Student Email sign-in. These linked, active students still use another method. Site administrators are never listed or switched.';
$string['switch_mailbox'] = 'College email';
$string['switch_nolocal'] = 'Student Email Manager (local_studentemail) is not installed, so there are no linked students to switch.';
$string['switch_none'] = 'Every linked, active student already uses Student Email sign-in.';
$string['switch_notenabled'] = 'Student Email sign-in is not enabled. Enable it on <a href="{$a}">Manage authentication</a> first.';
$string['switch_settingslink'] = 'Students whose account still uses another method are listed on the <a href="{$a}">switch page</a>.';
$string['switch_title'] = 'Switch linked students to Student Email sign-in';
$string['task_checkactivation'] = 'Check Student Email sign-in activation (free, never spends credits)';
$string['unlock_balance'] = 'LMS Labs credit balance: {$a}';
$string['unlock_button'] = 'Unlock';
$string['unlock_check'] = 'Check access';
$string['unlock_checkedat'] = '(checked {$a})';
$string['unlock_confirm'] = 'Activate Student Email sign-in for this site? If LMS Labs finds a Moodle Marketplace purchase for this site, nothing is charged. Otherwise {$a} LMS Labs credits are spent once. This cannot be undone.';
$string['unlock_confirmbutton'] = 'Unlock (at most {$a} credits)';
$string['unlock_credits'] = '{$a} credits';
$string['unlock_credits_text'] = 'No Marketplace purchase? The activation costs {$a} LMS Labs credits, charged once for this site. Credits are only spent when you press Unlock and confirm the price. Checking access is free, and nothing is ever charged automatically.';
$string['unlock_credits_text_noprice'] = 'No Marketplace purchase? The activation can also be paid once with LMS Labs credits. The price is shown here when LMS Labs can be reached, and credits are only spent after you confirm it.';
$string['unlock_credits_title'] = 'Activating with LMS Labs credits';
$string['unlock_intro'] = 'One-time activation of Student Email sign-in for this site. Sign-in in demo mode works without activation.';
$string['unlock_marketplace_intro'] = 'Buying Student Email sign-in on the Moodle Marketplace includes the one-time activation for one site. You do not pay again and no LMS Labs credits are used. LMS Labs recognises the purchase from the Moodle site address entered at checkout.';
$string['unlock_marketplace_support'] = 'If the purchase is not recognised (for example because a different site address was entered at checkout), contact LMS Labs support with your Marketplace order details. Pressing Unlock again will not fix it.';
$string['unlock_marketplace_title'] = 'Bought on the Moodle Marketplace?';
$string['unlock_msg_locked'] = 'Access checked: this site is not activated yet.';
$string['unlock_msg_unknown'] = 'LMS Labs could not be reached. Try again later; the plugin keeps working meanwhile.';
$string['unlock_msg_unlocked'] = 'Access checked: Student Email sign-in is activated on this site.';
$string['unlock_nocredentials'] = 'Enter your LMS Labs Site ID and API key in the <a href="{$a}">plugin settings</a> first.';
$string['unlock_noprice'] = 'LMS Labs did not confirm the activation price, so nothing can be unlocked right now. Try again later.';
$string['unlock_outcome_already'] = 'This site was already activated. Nothing was charged.';
$string['unlock_outcome_ambiguous'] = 'Not activated: LMS Labs could not match this site to a single Marketplace purchase. Contact LMS Labs support; trying again will not fix this. {$a->message}';
$string['unlock_outcome_changed'] = 'Not activated: the price changed after you confirmed it. Nothing was charged. Review the new price and try again.';
$string['unlock_outcome_insufficient'] = 'Not activated: not enough LMS Labs credits. Nothing was charged. {$a->message}';
$string['unlock_outcome_nocredentials'] = 'Not activated: enter your LMS Labs Site ID and API key first. Nothing was sent.';
$string['unlock_outcome_purchase'] = 'Student Email sign-in is activated from your Moodle Marketplace purchase. No credits were used.';
$string['unlock_outcome_refused'] = 'Not activated: LMS Labs refused the request ({$a->message}).';
$string['unlock_outcome_unknown'] = 'LMS Labs did not give a clear answer ({$a->message}). Press Check access before trying again.';
$string['unlock_outcome_unlocked'] = 'Student Email sign-in is activated on this site. LMS Labs recorded {$a->credits} credits for the activation.';
$string['unlock_required'] = 'Student Email sign-in is not activated on this site, so students cannot sign in with their mailbox password yet. If you bought it on the Moodle Marketplace, the purchase includes the activation and there is nothing more to pay: open the <a href="{$a}">Activation page</a> to link it. Without a Marketplace purchase, the same page shows the one-time LMS Labs credit price; credits are only spent after you confirm it. Sign-in in demo mode works without activation.';
$string['unlock_status'] = 'Activation status';
$string['unlock_status_locked'] = 'Not activated';
$string['unlock_status_unlocked'] = 'Activated';
$string['unlock_step1'] = 'At Marketplace checkout, enter this Moodle site\'s web address.';
$string['unlock_step2'] = 'Register this site at lms-labs.com with the same web address. This gives you a Site ID and an API key.';
$string['unlock_step3'] = 'Enter the Site ID and API key in the <a href="{$a}">plugin settings</a> (or in LMS Labs Central Config if you use it).';
$string['unlock_step4'] = 'Come back to this page and press Unlock. LMS Labs finds your Marketplace purchase and activates the plugin without any charge.';
$string['unlock_title'] = 'Student Email sign-in activation';
$string['unlock_unlimited'] = 'Unlimited';
