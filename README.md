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

## Signing in with the college email address

Students can type either their Moodle username or their college email
address. With *Allow email address as username* on, a college address that is
linked to a student in Student Email Manager signs in to that student's own
Moodle account. An address linked to someone else is refused; no new account
is created for it.

Moodle checks a password only with the account's own authentication method,
so linked students need their account set to *Student Email*. The page
*Site administration > Plugins > Authentication > Switch students to Student
Email sign-in* lists linked students who still use another method and
switches them after you confirm. Site administrators are never switched.

## Activation and LMS Labs credits

Each site activates the plugin once, from *Site administration > Plugins >
Authentication > Student Email sign-in activation*. Demo mode needs no
activation.

**Bought on the Moodle Marketplace?** The Marketplace purchase includes the
activation. You do not pay again and no LMS Labs credits are used:

1. At Marketplace checkout, enter your Moodle site's web address.
2. Register that site at [lms-labs.com](https://lms-labs.com) with the same web
   address. This gives you a Site ID and an API key.
3. Enter them in this plugin's settings (Activation section). If you leave
   them empty, the ones entered in Student Email Manager are used.
4. Open the Activation page and press **Unlock**. LMS Labs recognises
   the purchase and activates the plugin at no charge.

**Without a Marketplace purchase**, the Activation page shows the one-time
price in LMS Labs credits, read live from lms-labs.com. Credits are only spent
when an administrator presses **Unlock** and then confirms that exact price.
Checking access is free.

Sign-in itself never contacts lms-labs.com: a daily scheduled task refreshes
the activation state, and sign-in reads only the stored result. When a Site ID
and API key are set and LMS Labs reports that the site is not activated,
Student Email sign-in is refused until it is; if LMS Labs cannot be reached,
sign-in keeps working. Only the Site ID, the API key and the site address are
sent to lms-labs.com.

## Requirements

Moodle 4.2 to 5.3, Student Email Manager (`local_studentemail`), and the PHP
`imap` extension (not needed in demo mode).

## Current Release

Version 1.4.0 fixes college-address sign-in, adds the Activation page and the
page that switches linked students to Student Email sign-in.

## Licence

GNU GPL v3 or later.
