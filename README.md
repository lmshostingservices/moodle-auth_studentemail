# auth_studentemail

## Summary

Lets students log into Moodle using their provisioned college email address and mailbox password, verified in real-time via IMAP against the cPanel mail server.

## Description

Lets students log into Moodle using their provisioned college email address and mailbox password, verified in real-time via IMAP against the cPanel mail server. Works alongside Student Email Manager (localstudentemail). Supports login with full email address (stu0001@students.college.edu.au) or Moodle username. Only active provisioned accounts are accepted — suspended or archived students cannot log in even with a correct password. Staff and admins are completely unaffected (plugin silently falls through for users with no provisioned email). Configurable IMAP host, port, SSL/TLS encryption, certificate validation skip (for cPanel self-signed certs), and connection timeout. Requires PHP imap extension on the Moodle server.

## Current Release

Version 1.3.7 republishes the reviewed authoritative source under a new immutable tag because the historical tag contained a different source tree. There are no functional changes in this release.

## Licence

GNU GPL v3 or later.
