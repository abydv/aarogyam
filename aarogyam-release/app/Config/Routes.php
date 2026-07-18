<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// SEO
$routes->get('robots.txt', 'Seo::robots');
$routes->get('sitemap.xml', 'Seo::sitemap');

// Public site
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('services', 'Services::index');
$routes->get('services/(:segment)', 'Services::show/$1');
$routes->get('doctors', 'Doctors::index');
$routes->get('doctors/(:segment)', 'Doctors::show/$1');
$routes->get('blog', 'Blog::index');
$routes->get('blog/(:segment)', 'Blog::show/$1');
$routes->get('gallery', 'Home::gallery');
$routes->get('testimonials', 'Home::testimonials');
$routes->get('contact', 'Contact::index');
$routes->post('contact', 'Contact::submit');

$routes->get('lang/(:segment)', 'Home::switchLang/$1');

// Bill (public view - requires bill link, restricted by session)
$routes->get('bill/(:num)', 'Bill::view/$1', ['filter' => 'auth']);
$routes->get('bill/(:num)/print', 'Bill::printable/$1', ['filter' => 'auth']);

// Auth
$routes->group('auth', static function ($routes) {
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::doRegister');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::doLogin');
    $routes->get('logout', 'Auth::logout');
});

// Patient dashboard
$routes->group('dashboard', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('appointments', 'Dashboard::appointments');
    $routes->get('history', 'Dashboard::history');
    $routes->get('bills', 'Dashboard::bills');
    $routes->get('profile', 'Dashboard::profile');
    $routes->post('profile', 'Dashboard::updateProfile');
});

// Appointment booking
$routes->get('book-appointment', 'Appointment::book');
$routes->post('book-appointment', 'Appointment::submit', ['filter' => 'auth']);
$routes->post('appointment/coupon', 'Appointment::checkCoupon');
$routes->post('appointment/slots', 'Appointment::slots');
$routes->get('appointment/success/(:num)', 'Appointment::success/$1', ['filter' => 'auth']);
$routes->get('appointment/cancel/(:num)', 'Appointment::cancel/$1', ['filter' => 'auth']);

// Payment gateways
$routes->post('payment/create', 'Payment::create', ['filter' => 'auth']);
$routes->post('payment/verify', 'Payment::verify', ['filter' => 'auth']);
$routes->get('payment/phonepe/callback/(:num)', 'Payment::phonepeCallback/$1', ['filter' => 'auth']);
$routes->post('payment/phonepe/callback/(:num)', 'Payment::phonepeCallback/$1', ['filter' => 'auth']);

// Admin (admin only)
$routes->group('admin', ['filter' => 'admin:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('services', 'Services::index');
    $routes->get('services/new', 'Services::create');
    $routes->post('services/new', 'Services::store');
    $routes->get('services/edit/(:num)', 'Services::edit/$1');
    $routes->post('services/edit/(:num)', 'Services::update/$1');
    $routes->get('services/delete/(:num)', 'Services::delete/$1');

    $routes->get('doctors', 'Doctors::index');
    $routes->get('doctors/new', 'Doctors::create');
    $routes->post('doctors/new', 'Doctors::store');
    $routes->get('doctors/edit/(:num)', 'Doctors::edit/$1');
    $routes->post('doctors/edit/(:num)', 'Doctors::update/$1');
    $routes->get('doctors/delete/(:num)', 'Doctors::delete/$1');

    $routes->get('testimonials', 'Testimonials::index');
    $routes->get('testimonials/new', 'Testimonials::create');
    $routes->post('testimonials/new', 'Testimonials::store');
    $routes->get('testimonials/delete/(:num)', 'Testimonials::delete/$1');

    $routes->get('banners', 'Banners::index');
    $routes->get('banners/new', 'Banners::create');
    $routes->post('banners/new', 'Banners::store');
    $routes->get('banners/edit/(:num)', 'Banners::edit/$1');
    $routes->post('banners/edit/(:num)', 'Banners::update/$1');
    $routes->get('banners/delete/(:num)', 'Banners::delete/$1');

    $routes->get('coupons', 'Coupons::index');
    $routes->get('coupons/new', 'Coupons::create');
    $routes->post('coupons/new', 'Coupons::store');
    $routes->get('coupons/edit/(:num)', 'Coupons::edit/$1');
    $routes->post('coupons/edit/(:num)', 'Coupons::update/$1');
    $routes->get('coupons/delete/(:num)', 'Coupons::delete/$1');

    $routes->get('settings', 'Settings::index');
    $routes->post('settings', 'Settings::save');

    $routes->get('reports', 'Reports::index');
    $routes->get('users', 'Users::index');

    $routes->get('staff', 'Staff::index');
    $routes->get('staff/new', 'Staff::create');
    $routes->post('staff/new', 'Staff::store');
    $routes->get('staff/edit/(:num)', 'Staff::edit/$1');
    $routes->post('staff/edit/(:num)', 'Staff::update/$1');
    $routes->get('staff/delete/(:num)', 'Staff::delete/$1');
});

// Admin (blogs - editor OR admin)
$routes->group('admin', ['filter' => 'admin:admin,editor', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('blogs', 'Blogs::index');
    $routes->get('blogs/new', 'Blogs::create');
    $routes->post('blogs/new', 'Blogs::store');
    $routes->get('blogs/edit/(:num)', 'Blogs::edit/$1');
    $routes->post('blogs/edit/(:num)', 'Blogs::update/$1');
    $routes->get('blogs/delete/(:num)', 'Blogs::delete/$1');
});

// Admin (appointments/bills/hours/payments - receptionist OR admin)
$routes->group('admin', ['filter' => 'admin:admin,receptionist', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('appointments', 'Appointments::index');
    $routes->get('appointments/(:num)', 'Appointments::view/$1');
    $routes->post('appointments/status/(:num)', 'Appointments::updateStatus/$1');
    $routes->post('appointments/history/(:num)', 'Appointments::addHistory/$1');

    $routes->get('bills', 'Bills::index');
    $routes->get('bills/(:num)', 'Bills::view/$1');
    $routes->get('bills/edit/(:num)', 'Bills::edit/$1');
    $routes->post('bills/edit/(:num)', 'Bills::update/$1');
    $routes->post('bills/mark-paid/(:num)', 'Bills::markPaid/$1');

    $routes->get('hours', 'Hours::index');
    $routes->post('hours', 'Hours::save');
    $routes->post('hours/holiday', 'Hours::addHoliday');
    $routes->get('hours/holiday/delete/(:num)', 'Hours::deleteHoliday/$1');

    $routes->get('payments', 'Payments::index');
    $routes->get('contacts', 'Contacts::index');
});
