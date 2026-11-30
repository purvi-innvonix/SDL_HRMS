<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
 */
$route['default_controller'] = 'account';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['powerups-seminar'] = 'seminar';
$route['powerups-seminar/thanks'] = 'seminar/thank_you';
$route['powerups-seminar/(:any)'] = 'seminar/thank_you';

/**Create Api routes for timesheet extension */
$route['login-check'] = 'api/login/login_api'; //check login API
$route['get-user-project/(:any)'] = 'api/login/getUserProject/$1'; //get login user all projects
$route['get-project-task/(.*)'] = 'api/login/getProjectTask/$1'; //get login user selected project task

$route['get-running-timer/(:any)'] = 'api/timesheet_manage/get_running_request/$1'; //get user runtime timer data
$route['start-timer'] = 'api/timesheet_manage/start_timer';
$route['stop-timer'] = 'api/timesheet_manage/stop_timer';
$route['inout_api'] = 'api/Api/inout';