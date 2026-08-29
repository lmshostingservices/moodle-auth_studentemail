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
$plugin->version   = 2026082901;
$plugin->requires  = 2022041900; // Moodle 4.0+
$plugin->supported = [400, 500];
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.3.7'; // RELEASE RECOVERY: Republished the reviewed authoritative source under a new immutable tag because the historical tag contained a different source tree. No functional changes.
