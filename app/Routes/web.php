<?php
/**
 * Web Routes
 * 
 * Public routes for the application
 * All routes are automatically prefixed with web middleware
 */

// Get router instance from container
$router = app(App\Core\Router::class);

// ============================================
// PUBLIC PAGES
// ============================================

$router->get('/', 'PageControllers\\HomeController@index');
$router->get('/about', 'PageControllers\\AboutController@index');
$router->get('/programs', 'PageControllers\\ProgramsController@index');
$router->get('/programs/{slug}', 'PageControllers\\ProgramsController@show');
$router->get('/impact', 'PageControllers\\ImpactController@dashboard');

// Get Involved
$router->get('/get-involved/volunteer', 'PageControllers\\VolunteerController@index');
$router->get('/get-involved/partnerships', 'PageControllers\\ProgramsController@partnershipPage');
$router->get('/get-involved/advocacy', 'PageControllers\\ProgramsController@advocacy');

// Donations
$router->get('/donate', 'Donation\\DonationController@index');
$router->post('/donate', 'Donation\\DonationController@checkout');
$router->get('/donation/{id}/success', 'Donation\\DonationController@success');

// Stories & Blog
$router->get('/stories', 'PageControllers\\StoriesController@index');
$router->get('/stories/{slug}', 'PageControllers\\StoriesController@show');

// Events
$router->get('/events', 'PageControllers\\EventsController@index');
$router->get('/events/{slug}', 'PageControllers\\EventsController@show');

// Transparency
$router->get('/transparency', 'PageControllers\\TransparencyController@index');
$router->get('/transparency/reports', 'PageControllers\\TransparencyController@reports');
$router->get('/transparency/audits', 'PageControllers\\TransparencyController@audits');

// Contact
$router->get('/contact', 'PageControllers\\ContactController@index');
$router->post('/contact', 'PageControllers\\ContactController@submit');

// ============================================
// AUTHENTICATION ROUTES
// ============================================

$router->get('/login', 'AuthControllers\\LoginController@show');
$router->post('/login', 'AuthControllers\\LoginController@store');
$router->get('/register', 'AuthControllers\\RegisterController@show');
$router->post('/register', 'AuthControllers\\RegisterController@store');
$router->post('/logout', 'AuthControllers\\LoginController@destroy');
$router->get('/password-reset', 'AuthControllers\\PasswordController@show');
$router->post('/password-reset', 'AuthControllers\\PasswordController@store');

// ============================================
// PROTECTED ROUTES - REQUIRE AUTHENTICATION
// ============================================

// Donor Dashboard & Profile
$router->get('/dashboard/donor', 'DashboardControllers\\DonorDashboardController@index');
$router->get('/profile/edit', 'DashboardControllers\\ProfileController@edit');
$router->post('/profile/update', 'DashboardControllers\\ProfileController@update');
$router->get('/settings', 'DashboardControllers\\SettingsController@index');
$router->post('/settings/password', 'DashboardControllers\\SettingsController@updatePassword');

$router->get('/donation/history', 'Donation\\DonationController@dashboard');
$router->get('/donation/{id}/receipt', 'Donation\\DonationController@receipt');

// Volunteer Dashboard
$router->get('/dashboard/volunteer', 'DashboardControllers\\VolunteerDashboardController@index');
$router->post('/volunteer/register', 'Volunteer\\VolunteerController@register');
$router->get('/volunteer/assignments', 'Volunteer\\AssignmentController@index');
$router->post('/volunteer/log-hours', 'Volunteer\\HoursController@store');

// Event Registration
$router->post('/events/{id}/register', 'PageControllers\\EventsController@register');

// ============================================
// ADMIN ROUTES - REQUIRE ADMIN ROLE
// ============================================

$router->get('/dashboard/admin', 'DashboardControllers\\AdminDashboardController@index');

// User Management
$router->get('/admin/users', 'Admin\\UserManagementController@index');
$router->get('/admin/users/create', 'Admin\\UserManagementController@create');
$router->post('/admin/users', 'Admin\\UserManagementController@store');
$router->get('/admin/users/{id}/edit', 'Admin\\UserManagementController@edit');
$router->put('/admin/users/{id}', 'Admin\\UserManagementController@update');
$router->post('/admin/users/{id}/block', 'Admin\\UserManagementController@block');
$router->post('/admin/users/{id}/ban', 'Admin\\UserManagementController@ban');
$router->post('/admin/users/{id}/activate', 'Admin\\UserManagementController@activate');
$router->post('/admin/users/{id}/delete', 'Admin\\UserManagementController@destroy');

// Role Management
$router->get('/admin/roles', 'Admin\\RoleController@index');
$router->post('/admin/roles', 'Admin\\RoleController@store');
$router->put('/admin/roles/{id}', 'Admin\\RoleController@update');

// Child Case Management
$router->get('/admin/children', 'Admin\\ChildMgmtController@index');
$router->get('/admin/children/{id}/cases', 'Admin\\ChildMgmtController@cases');
$router->post('/admin/children/{id}/cases', 'Admin\\ChildMgmtController@storeCase');

// Volunteer Management
$router->get('/admin/volunteers', 'Admin\\VolunteerMgmtController@index');
$router->get('/admin/volunteers/{id}', 'Admin\\VolunteerMgmtController@show');
$router->put('/admin/volunteers/{id}/verify', 'Admin\\VolunteerMgmtController@verify');
$router->delete('/admin/volunteers/{id}', 'Admin\\VolunteerMgmtController@destroy');
$router->post('/admin/volunteers/{id}/ban', 'Admin\\VolunteerMgmtController@ban');

// Event Management
$router->get('/admin/events', 'Admin\\EventMgmtController@index');
$router->get('/admin/events/create', 'Admin\\EventMgmtController@create');
$router->post('/admin/events', 'Admin\\EventMgmtController@store');
$router->get('/admin/events/{id}/edit', 'Admin\\EventMgmtController@edit');
$router->put('/admin/events/{id}', 'Admin\\EventMgmtController@update');
$router->delete('/admin/events/{id}', 'Admin\\EventMgmtController@destroy');

// Reports
$router->get('/admin/reports', 'Admin\\ReportController@index');
$router->get('/admin/reports/export', 'Admin\\ReportController@export');

// Partner Management
$router->get('/admin/partners', 'Admin\\PartnerMgmtController@index');
$router->get('/admin/partners/create', 'Admin\\PartnerMgmtController@create');
$router->post('/admin/partners', 'Admin\\PartnerMgmtController@store');
$router->get('/admin/partners/{id}/edit', 'Admin\\PartnerMgmtController@edit');
$router->post('/admin/partners/{id}', 'Admin\\PartnerMgmtController@update');
$router->post('/admin/partners/{id}/delete', 'Admin\\PartnerMgmtController@destroy');

// Settings
$router->get('/admin/settings', 'Admin\\SettingsController@index');
$router->post('/admin/settings', 'Admin\\SettingsController@update');
$router->put('/admin/settings', 'Admin\\SettingsController@update');

// Audit Log
$router->get('/admin/audit', 'Admin\\AuditController@index');

// Page CMS
$router->get('/admin/cms', 'Admin\\PageCMSController@index');
$router->get('/admin/cms/{id}/edit', 'Admin\\PageCMSController@edit');
$router->put('/admin/cms/{id}', 'Admin\\PageCMSController@updatePage');
$router->post('/admin/cms/{id}/sections', 'Admin\\PageCMSController@addSection');
$router->put('/admin/cms/{id}/sections/{section_id}', 'Admin\\PageCMSController@updateSection');
$router->delete('/admin/cms/{id}/sections/{section_id}', 'Admin\\PageCMSController@deleteSection');

// ============================================
// API ROUTES (API PREFIX)
// ============================================

// Authentication API
$router->post('/api/v1/auth/login', 'Api\\v1\\AuthApiController@login');
$router->post('/api/v1/auth/logout', 'Api\\v1\\AuthApiController@logout');
$router->post('/api/v1/auth/refresh', 'Api\\v1\\AuthApiController@refresh');

// Donation API
$router->get('/api/v1/donations', 'Api\\v1\\DonationApiController@index');
$router->post('/api/v1/donations', 'Api\\v1\\DonationApiController@store');
$router->get('/api/v1/donations/{id}', 'Api\\v1\\DonationApiController@show');
$router->get('/api/v1/donations/{id}/receipt', 'Api\\v1\\DonationApiController@receipt');

// Volunteer API
$router->get('/api/v1/volunteers', 'Api\\v1\\VolunteerApiController@index');
$router->post('/api/v1/volunteers/register', 'Api\\v1\\VolunteerApiController@register');
$router->get('/api/v1/volunteers/{id}', 'Api\\v1\\VolunteerApiController@show');
$router->post('/api/v1/volunteers/{id}/hours', 'Api\\v1\\VolunteerApiController@logHours');

// Event API
$router->get('/api/v1/events', 'Api\\v1\\EventApiController@index');
$router->get('/api/v1/events/{id}', 'Api\\v1\\EventApiController@show');
$router->post('/api/v1/events/{id}/register', 'Api\\v1\\EventApiController@register');

// Child API
$router->get('/api/v1/children', 'Api\\v1\\ChildApiController@index');
$router->get('/api/v1/children/{id}', 'Api\\v1\\ChildApiController@show');

// Reports API
$router->get('/api/v1/reports/impact', 'Api\\v1\\ReportApiController@impact');
$router->get('/api/v1/reports/financial', 'Api\\v1\\ReportApiController@financial');
$router->get('/api/v1/reports/programs', 'Api\\v1\\ReportApiController@programs');
$router->get('/api/admin/stats', 'DashboardControllers\\AdminDashboardController@apiStats');
$router->get('/api/admin/donations/{id}', 'Admin\\ReportController@apiDetail');

// Webhooks
$router->post('/api/v1/webhooks/payment', 'Api\\v1\\WebhookController@handlePayment');
$router->post('/api/v1/webhooks/email', 'Api\\v1\\WebhookController@handleEmail');

// ============================================
// ERROR ROUTES
// ============================================

$router->get('/404', 'ErrorController@notFound');
$router->get('/403', 'ErrorController@forbidden');
$router->get('/500', 'ErrorController@error');
