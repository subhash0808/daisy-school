<?php

defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome/index';
$route['user/resetpassword/([a-z]+)/(:any)'] = 'site/resetpassword/$1/$2';
$route['admin/resetpassword/(:any)'] = 'site/admin_resetpassword/$1';
$route['admin/unauthorized'] = 'admin/admin/unauthorized';
$route['parent/unauthorized'] = 'parent/parents/unauthorized';
$route['student/unauthorized'] = 'user/user/unauthorized';
$route['teacher/unauthorized'] = 'teacher/teacher/unauthorized';
$route['accountant/unauthorized'] = 'accountant/accountant/unauthorized';
$route['librarian/unauthorized'] = 'librarian/librarian/unauthorized';
$route['404_override'] = 'school/show_404';
$route['translate_uri_dashes'] = FALSE;
$route['cron/(:any)'] = 'cron/index/$1';
$route['whatsapp/webhook'] = 'webhooks/whatsapp';

// Public QR visitor gate pass. Keep the action routes before the token route.
$route['visitor/gate/(:any)/lookup'] = 'visitorpass/lookup/$1';
$route['visitor/gate/(:any)/students'] = 'visitorpass/search_students/$1';
$route['visitor/gate/(:any)/submit'] = 'visitorpass/submit/$1';
$route['visitor/gate/(:any)'] = 'visitorpass/gate/$1';
$route['visitor/pass/(:any)'] = 'visitorpass/status/$1';

//======= front url rewriting==========
$route['page/(:any)'] = 'welcome/page/$1';
$route['read/(:any)'] = 'welcome/read/$1';
$route['online_admission'] = 'welcome/admission';
$route['frontend'] = 'welcome';
