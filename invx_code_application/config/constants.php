<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
 */
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
 */
defined('FILE_READ_MODE') OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') OR define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
 */
defined('FOPEN_READ') OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESCTRUCTIVE') OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE') OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
 */
defined('EXIT_SUCCESS') OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR') OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG') OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE') OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS') OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT') OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE') OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN') OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX') OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

defined('SIDEBAR_TITLE_LENGTH') OR define('SIDEBAR_TITLE_LENGTH', 15);
defined('LEAVE_QUARTER_FULL') OR define('LEAVE_QUARTER_FULL', 4);
defined('LEAVE_QUARTER_SECOND') OR define('LEAVE_QUARTER_SECOND', 2.5);
defined('LEAVE_QUARTER_THIRD') OR define('LEAVE_QUARTER_THIRD', 1.5);
defined('LEAVE_PRIMARY_TYPE_SICK') OR define('LEAVE_PRIMARY_TYPE_SICK', 1);
defined('LEAVE_PRIMARY_TYPE_PAID') OR define('LEAVE_PRIMARY_TYPE_PAID', 2);
defined('LEAVE_PRIMARY_TYPE_PROBATION') OR define('LEAVE_PRIMARY_TYPE_PROBATION', 3);
defined('LEAVE_PRIMARY_TYPE_COMPOSITION') OR define('LEAVE_PRIMARY_TYPE_COMPOSITION', 5);
defined('LEAVE_PRIMARY_TYPE_LWP') OR define('LEAVE_PRIMARY_TYPE_LWP', 6);
defined('LEAVE_PRIMARY_TYPE_NOTICE') OR define('LEAVE_PRIMARY_TYPE_NOTICE', 7);
defined('LEAVE_PRIMARY_TYPE_BIRTHDAY') OR define('LEAVE_PRIMARY_TYPE_BIRTHDAY', 8);
defined('LEAVE_PRIMARY_TYPE_ANNIVERSARY') OR define('LEAVE_PRIMARY_TYPE_ANNIVERSARY', 9);
defined('LEAVE_PRIMARY_TYPE_INTERNSHIP') OR define('LEAVE_PRIMARY_TYPE_INTERNSHIP', 10);
defined('LEAVE_STATUS_PENDING') OR define('LEAVE_STATUS_PENDING', 1);
defined('LEAVE_STATUS_APPROVE') OR define('LEAVE_STATUS_APPROVE', 2);
defined('LEAVE_STATUS_REJECT') OR define('LEAVE_STATUS_REJECT', 3);
defined('SICKLEAVE_QUARTER_ONE') OR define('SICKLEAVE_QUARTER_ONE', 5);
defined('SICKLEAVE_QUARTER_TWO') OR define('SICKLEAVE_QUARTER_TWO', 3);
defined('SICKLEAVE_QUARTER_THREE') OR define('SICKLEAVE_QUARTER_THREE', 2.5);
defined('SICKLEAVE_QUARTER_FOUR') OR define('SICKLEAVE_QUARTER_FOUR', 1.5);

defined('ADMIN_EMAIL') OR define('ADMIN_EMAIL', "purvi.patel@innvonix.com");
defined('HR_EMAIL') OR define('HR_EMAIL', "purvi.patel@innvonix.com");
defined('HR_FIRST_NAME') OR define('HR_FIRST_NAME', "HR");
defined('HR_LAST_NAME') OR define('HR_LAST_NAME', "Innvonix Tech Solutions");
defined('URL_ASSETS_POST') OR define('URL_ASSETS_POST', "administrative/assets/post/");

defined('DY_LETTER_TOP_MARGIN') OR define('DY_LETTER_TOP_MARGIN', 40);
defined('DY_LETTER_LEFT_MARGIN') OR define('DY_LETTER_LEFT_MARGIN', 15);
defined('DY_LETTER_RIGHT_MARGIN') OR define('DY_LETTER_RIGHT_MARGIN', 15);
defined('DY_LETTER_BOTTOM_MARGIN') OR define('DY_LETTER_BOTTOM_MARGIN', 27);

defined('IS_PROJECT_VIEW') OR define('IS_PROJECT_VIEW', 1);
defined('IS_PROJECT_INSERT') OR define('IS_PROJECT_INSERT', 2);
defined('IS_PROJECT_UPDATE') OR define('IS_PROJECT_UPDATE', 3);
defined('IS_PROJECT_DELETE') OR define('IS_PROJECT_DELETE', 4);

// key for Manager dashboard permission for project module
defined('IS_MANAGER') OR define('IS_MANAGER', 12);

// key for User dashboard permission for project module
defined('IS_USER') OR define('IS_USER', 2);