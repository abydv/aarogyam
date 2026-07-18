<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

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

// Language switch
$routes->get('lang/(:segment)', 'Home::switchLang/$1');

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
    $routes->get('profile', 'Dashboard::profile');
    $routes->post('profile', 'Dashboard::updateProfile');
});

// Appointment booking
$routes->get('book-appointment', 'Appointment::book');
$routes->post('book-appointment', 'Appointment::submit', ['filter' => 'auth']);
$routes->get('appointment/success/(:num)', 'Appointment::success/$1', ['filter' => 'auth']);
$routes->get('appointment/cancel/(:num)', 'Appointment::cancel/$1', ['filter' => 'auth']);

// Razorpay payment
$routes->post('payment/create', 'Payment::create', ['filter' => 'auth']);
$routes->post('payment/verify', 'Payment::verify', ['filter' => 'auth']);

// Admin
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('appointments', 'Appointments::index');
    $routes->get('appointments/(:num)', 'Appointments::view/$1');
    $routes->post('appointments/status/(:num)', 'Appointments::updateStatus/$1');
    $routes->post('appointments/history/(:num)', 'Appointments::addHistory/$1');

    $routes->get('services', 'Services::index');
    $routes->get('services/new', 'Services::create');
    $routes->post('services/new', 'Services::store');
    $routes->get('services/edit/(:num)', 'Services::edit/$1');
    $routes->post('services/edit/(:num)', 'Services::update/$1');
    $routes->get('services/delete/(:num)', 'Services::delete/$1');

    $routes->get('blogs', 'Blogs::index');
    $routes->get('blogs/new', 'Blogs::create');
    $routes->post('blogs/new', 'Blogs::store');
    $routes->get('blogs/edit/(:num)', 'Blogs::edit/$1');
    $routes->post('blogs/edit/(:num)', 'Blogs::update/$1');
    $routes->get('blogs/delete/(:num)', 'Blogs::delete/$1');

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

    $routes->get('users', 'Users::index');
    $routes->get('contacts', 'Contacts::index');
});
