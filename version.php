<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Student Email IMAP Authentication — version information.
 *
 * @package    auth_studentemail
 * @copyright  2026 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'auth_studentemail';
$plugin->version   = 2026072300207;
$plugin->requires  = 2022041900; // Moodle 4.0+
$plugin->supported = [400, 500];
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.3.6'; // BUG FIX: try_provisioned_login() was returning string 'true' instead of boolean true, causing user_login() strict comparison (=== true) to always fail — students could never log in via provisioned mode, always falling through to direct IMAP with bare username. Fixed return type to bool. v1.1.0 — Merged release. Incorporates full moodlehq/moodle-auth_imap feature set (multi-host comma-separated list, imap/pop3/nntp, SSL/TLS/none, novalidate-cert, timeout, strip-domain) PLUS Student Email Manager integration (provisioned email lookup, active-account status gate, login with college email or Moodle username). Requires PHP imap extension.
