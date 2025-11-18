<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Agency Portal Routes (Authentication)
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Agency Portal Routes (Dashboard & Main Features)
$routes->get('dashboard', 'Dashboard::index');

// Agency User Management Routes
$routes->group('agency', function($routes) {
    $routes->get('users', 'AgencyUser::index');
    $routes->get('users/create', 'AgencyUser::create');
    $routes->post('users/store', 'AgencyUser::store');
    $routes->get('users/view/(:num)', 'AgencyUser::show/$1');
    $routes->get('users/edit/(:num)', 'AgencyUser::edit/$1');
    $routes->post('users/update/(:num)', 'AgencyUser::update/$1');
    $routes->delete('users/delete/(:num)', 'AgencyUser::delete/$1');
    
    // Facility Management Routes
    $routes->get('facilities', 'AgencyFacility::index');
    $routes->get('facilities/create', 'AgencyFacility::create');
    $routes->post('facilities/store', 'AgencyFacility::store');
    $routes->get('facilities/view/(:num)', 'AgencyFacility::show/$1');
    $routes->get('facilities/edit/(:num)', 'AgencyFacility::edit/$1');
    $routes->post('facilities/update/(:num)', 'AgencyFacility::update/$1');
    $routes->delete('facilities/delete/(:num)', 'AgencyFacility::delete/$1');
    
    // Order Management Routes
    $routes->get('orders', 'AgencyOrder::index');
    $routes->get('orders/create', 'AgencyOrder::create');
    $routes->post('orders/store', 'AgencyOrder::store');
    $routes->get('orders/view/(:num)', 'AgencyOrder::show/$1');
    $routes->get('orders/edit/(:num)', 'AgencyOrder::edit/$1');
    $routes->post('orders/update/(:num)', 'AgencyOrder::update/$1');
    $routes->delete('orders/delete/(:num)', 'AgencyOrder::delete/$1');
});

// Dakoii Portal Routes (Super Admin)
$routes->group('dakoii', function($routes) {
    $routes->get('/', 'Dakoii::index');
    $routes->post('login', 'Dakoii::login');
    $routes->get('dashboard', 'Dakoii::dashboard');
    $routes->get('logout', 'Dakoii::logout');
    
    // Profile & Settings Routes
    $routes->get('profile', 'Dakoii::profile');
    $routes->post('profile/update', 'Dakoii::updateProfile');
    $routes->get('settings', 'Dakoii::settings');
    $routes->post('settings/change-password', 'Dakoii::changePassword');
    
    // Agency Routes
    $routes->get('agencies', 'DakoiiAgency::index');
    $routes->get('agencies/create', 'DakoiiAgency::create');
    $routes->post('agencies/store', 'DakoiiAgency::store');
    $routes->get('agencies/view/(:num)', 'DakoiiAgency::show/$1');
    $routes->get('agencies/edit/(:num)', 'DakoiiAgency::edit/$1');
    $routes->post('agencies/update/(:num)', 'DakoiiAgency::update/$1');
    $routes->delete('agencies/delete/(:num)', 'DakoiiAgency::delete/$1');
    
    // Admin User Routes
    $routes->get('admin-users', 'DakoiiAdminUser::index');
    $routes->get('admin-users/create', 'DakoiiAdminUser::create');
    $routes->post('admin-users/store', 'DakoiiAdminUser::store');
    $routes->get('admin-users/view/(:num)', 'DakoiiAdminUser::show/$1');
    $routes->get('admin-users/edit/(:num)', 'DakoiiAdminUser::edit/$1');
    $routes->post('admin-users/update/(:num)', 'DakoiiAdminUser::update/$1');
    $routes->delete('admin-users/delete/(:num)', 'DakoiiAdminUser::delete/$1');
    
    // Permission Routes
    $routes->get('permissions', 'DakoiiPermission::index');
    $routes->get('permissions/create', 'DakoiiPermission::create');
    $routes->post('permissions/store', 'DakoiiPermission::store');
    $routes->get('permissions/view/(:num)', 'DakoiiPermission::show/$1');
    $routes->get('permissions/edit/(:num)', 'DakoiiPermission::edit/$1');
    $routes->post('permissions/update/(:num)', 'DakoiiPermission::update/$1');
    $routes->delete('permissions/delete/(:num)', 'DakoiiPermission::delete/$1');
    
    // Pharmaceutical Category Routes
    $routes->get('pharmaceutical-categories', 'DakoiiPharmaceuticalCategory::index');
    $routes->get('pharmaceutical-categories/create', 'DakoiiPharmaceuticalCategory::create');
    $routes->post('pharmaceutical-categories/store', 'DakoiiPharmaceuticalCategory::store');
    $routes->get('pharmaceutical-categories/view/(:num)', 'DakoiiPharmaceuticalCategory::show/$1');
    $routes->get('pharmaceutical-categories/edit/(:num)', 'DakoiiPharmaceuticalCategory::edit/$1');
    $routes->post('pharmaceutical-categories/update/(:num)', 'DakoiiPharmaceuticalCategory::update/$1');
    $routes->delete('pharmaceutical-categories/delete/(:num)', 'DakoiiPharmaceuticalCategory::delete/$1');
    
    // Pharmaceutical Routes
    $routes->get('pharmaceuticals', 'DakoiiPharmaceutical::index');
    $routes->get('pharmaceuticals/create', 'DakoiiPharmaceutical::create');
    $routes->post('pharmaceuticals/store', 'DakoiiPharmaceutical::store');
    $routes->get('pharmaceuticals/view/(:num)', 'DakoiiPharmaceutical::show/$1');
    $routes->get('pharmaceuticals/edit/(:num)', 'DakoiiPharmaceutical::edit/$1');
    $routes->post('pharmaceuticals/update/(:num)', 'DakoiiPharmaceutical::update/$1');
    $routes->delete('pharmaceuticals/delete/(:num)', 'DakoiiPharmaceutical::delete/$1');
});
