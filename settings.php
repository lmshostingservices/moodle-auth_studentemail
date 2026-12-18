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
 * Admin settings for auth_studentemail.
 *
 * Appears at: Site Admin → Plugins → Authentication → Manage authentication
 * then click Settings next to "Student Email (IMAP)".
 *
 * @package    auth_studentemail
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Activation page (Moodle Marketplace purchase or LMS Labs credits) and the
// page that switches linked students to this sign-in method.
$ADMIN->add('authsettings', new admin_externalpage(
    'auth_studentemail_unlock',
    get_string('unlock_title', 'auth_studentemail'),
    new moodle_url('/auth/studentemail/unlock.php'),
    'moodle/site:config'
));
$ADMIN->add('authsettings', new admin_externalpage(
    'auth_studentemail_switch',
    get_string('switch_title', 'auth_studentemail'),
    new moodle_url('/auth/studentemail/switch.php'),
    'moodle/site:config'
));

if ($ADMIN->fulltree) {
    // Activation notice on this plugin's own settings page only. It reads the
    // stored state and makes no request to lms-labs.com.
    if (
        optional_param('section', '', PARAM_ALPHANUMEXT) === 'authsettingstudentemail'
            && !\auth_studentemail\unlock_verifier::can_sign_in()
    ) {
        \auth_studentemail\unlock_verifier::show_unlock_notice();
    }

    // LMS Labs activation.
    $settings->add(new admin_setting_heading(
        'auth_studentemail/activation_heading',
        get_string('activation_heading', 'auth_studentemail'),
        get_string('activation_heading_desc', 'auth_studentemail', (new moodle_url('/auth/studentemail/unlock.php'))->out(false))
    ));
    $settings->add(new admin_setting_configtext(
        'auth_studentemail/siteid',
        get_string('siteid', 'auth_studentemail'),
        get_string('siteid_desc', 'auth_studentemail'),
        '',
        PARAM_ALPHANUMEXT
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'auth_studentemail/apikey',
        get_string('apikey', 'auth_studentemail'),
        get_string('apikey_desc', 'auth_studentemail'),
        ''
    ));

    // -------------------------------------------------------------------------
    // PHP extension warning
    // -------------------------------------------------------------------------.
    $demoon = class_exists('\\local_studentemail\\local\\demo_server')
        && \local_studentemail\local\demo_server::is_enabled();
    if ($demoon) {
        $settings->add(new admin_setting_heading(
            'auth_studentemail/demo_notice',
            '',
            html_writer::div(get_string('demo_notice', 'auth_studentemail'), 'alert alert-info')
        ));
    } else if (!function_exists('imap_open')) {
        $settings->add(new admin_setting_heading(
            'auth_studentemail/noext_warning',
            '',
            html_writer::div(
                get_string('noext_warning', 'auth_studentemail'),
                'alert alert-danger'
            )
        ));
    }

    // -------------------------------------------------------------------------
    // IMAP Server Connection
    // Mirrors the official moodlehq/moodle-auth_imap settings structure.
    // -------------------------------------------------------------------------.
    $settings->add(new admin_setting_heading(
        'auth_studentemail/connection_heading',
        get_string('settings_connection', 'auth_studentemail'),
        get_string('settings_connection_desc', 'auth_studentemail')
    ));

    $settings->add(new admin_setting_configtext(
        'auth_studentemail/imap_host',
        get_string('imap_host', 'auth_studentemail'),
        get_string('imap_host_desc', 'auth_studentemail'),
        '',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configselect(
        'auth_studentemail/imap_type',
        get_string('imap_type', 'auth_studentemail'),
        get_string('imap_type_desc', 'auth_studentemail'),
        'imap',
        [
            'imap' => get_string('imap_type_imap', 'auth_studentemail'),
            'pop3' => get_string('imap_type_pop3', 'auth_studentemail'),
            'nntp' => get_string('imap_type_nntp', 'auth_studentemail'),
        ]
    ));

    $settings->add(new admin_setting_configtext(
        'auth_studentemail/imap_port',
        get_string('imap_port', 'auth_studentemail'),
        get_string('imap_port_desc', 'auth_studentemail'),
        '993',
        PARAM_INT
    ));

    $settings->add(new admin_setting_configselect(
        'auth_studentemail/imap_encryption',
        get_string('imap_encryption', 'auth_studentemail'),
        get_string('imap_encryption_desc', 'auth_studentemail'),
        'ssl',
        [
            'ssl'  => get_string('imap_encryption_ssl', 'auth_studentemail'),
            'tls'  => get_string('imap_encryption_tls', 'auth_studentemail'),
            'none' => get_string('imap_encryption_none', 'auth_studentemail'),
        ]
    ));

    $settings->add(new admin_setting_configcheckbox(
        'auth_studentemail/imap_novalidate',
        get_string('imap_novalidate', 'auth_studentemail'),
        get_string('imap_novalidate_desc', 'auth_studentemail'),
        '0'
    ));

    $settings->add(new admin_setting_configtext(
        'auth_studentemail/imap_timeout',
        get_string('imap_timeout', 'auth_studentemail'),
        get_string('imap_timeout_desc', 'auth_studentemail'),
        '10',
        PARAM_INT
    ));

    $settings->add(new admin_setting_configcheckbox(
        'auth_studentemail/strip_domain',
        get_string('strip_domain', 'auth_studentemail'),
        get_string('strip_domain_desc', 'auth_studentemail'),
        '0'
    ));

    // -------------------------------------------------------------------------
    // Student Email Manager Integration
    // -------------------------------------------------------------------------.
    $switchurl = (new moodle_url('/auth/studentemail/switch.php'))->out(false);
    $settings->add(new admin_setting_heading(
        'auth_studentemail/provisioned_heading',
        get_string('settings_provisioned', 'auth_studentemail'),
        get_string('settings_provisioned_desc', 'auth_studentemail')
            . ' ' . get_string('switch_settingslink', 'auth_studentemail', $switchurl)
    ));

    $settings->add(new admin_setting_configcheckbox(
        'auth_studentemail/provisioned_mode',
        get_string('provisioned_mode', 'auth_studentemail'),
        get_string('provisioned_mode_desc', 'auth_studentemail'),
        '1'
    ));

    $settings->add(new admin_setting_configcheckbox(
        'auth_studentemail/allow_email_username',
        get_string('allow_email_username', 'auth_studentemail'),
        get_string('allow_email_username_desc', 'auth_studentemail'),
        '1'
    ));

    $settings->add(new admin_setting_configcheckbox(
        'auth_studentemail/require_active',
        get_string('require_active', 'auth_studentemail'),
        get_string('require_active_desc', 'auth_studentemail'),
        '1'
    ));
}
