# auth_studentemail

## Summary

Lets students log into Moodle using their provisioned college email address and mailbox password, verified in real-time via IMAP against the cPanel mail server.

## Description

Lets students log into Moodle using their provisioned college email address and mailbox password, verified in real-time via IMAP against the cPanel mail server. Works alongside Student Email Manager (localstudentemail). Supports login with full email address (stu0001@students.college.edu.au) or Moodle username. Only active provisioned accounts are accepted — suspended or archived students cannot log in even with a correct password. Staff and admins are completely unaffected (plugin silently falls through for users with no provisioned email). Configurable IMAP host, port, SSL/TLS encryption, certificate validation skip (for cPanel self-signed certs), and connection timeout. Requires PHP imap extension on the Moodle server.

## Demo mode

When **demo mode** is ticked in Student Email Manager (`local_studentemail`
1.5.42 or later), this plugin checks passwords against Student Email
Manager's built-in demo mail server instead of IMAP, so it can be tried
without a mail server or the PHP imap extension:

1. In Student Email Manager, tick **Demo mode** and create an email for a
   student. Note the password shown (or reset it from the dashboard).
2. Enable **Student Email** under Site administration > Plugins >
   Authentication > Manage authentication, and set the student's
   authentication method to Student Email.
3. Log out and sign in as the student with their Moodle username (or student
   email address) and the mailbox password.

## Current Release

Version 1.3.9 adds demo mode sign-in and a full privacy declaration.

## Licence

GNU GPL v3 or later.
