## [v1.3.9] - 2026-12-09

### Added
- **Demo mode sign-in.** When demo mode is on in Student Email Manager (`local_studentemail` 1.5.42), students sign in with their provisioned student email or Moodle username and their demo mailbox password, checked against Student Email Manager's built-in demo mail server. No IMAP server, PHP imap extension or unlock is needed in demo mode. The settings page says when demo mode is on.

### Changed
- The privacy provider now declares that the sign-in sends the student's address and password to the IMAP mail server (it was a null provider).
- The unlock notice is now a language string and names LMS Labs credits instead of the old product name.

## [v1.3.8] - 2026-12-07

### Changed
- Supports Moodle 5.3. The declared supported range now runs to Moodle 5.3 (tested on 5.3.2), so the plugins overview no longer warns that this plugin does not support the site's Moodle version. Also tidies the code so it passes Moodle's own plugin checks (code style, documentation and build files only; no change to how it works). Nothing to do after upgrading.

## [v1.3.7] - 2026-08-29

### Changed
- RELEASE RECOVERY: Republished the reviewed authoritative source under a new immutable tag because the historical tag contained a different source tree. No functional changes.

# Changelog - auth_studentemail

