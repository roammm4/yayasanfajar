<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

$routes->get('/', 'HomeController::index');
$routes->get('/donasi', 'DonationController::index');
$routes->post('/donasi', 'DonationController::store', ['filter' => 'csrf']);
$routes->get('/artikel', 'ArticleController::index');
$routes->get('/artikel/(:segment)', 'ArticleController::show/$1');
$routes->get('/program', 'ProgramController::index');
$routes->get('/program/(:segment)', 'ProgramController::show/$1');
$routes->get('/kontak', 'ContactController::index');
$routes->post('/kontak', 'ContactController::store', ['filter' => 'csrf']);

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('login', 'AuthController::login', ['filter' => 'guestOnly']);
    $routes->post('login', 'AuthController::attempt', ['filter' => ['guestOnly', 'loginThrottle', 'csrf']]);
    $routes->post('logout', 'AuthController::logout', ['filter' => ['adminAuth', 'csrf']]);

    $routes->post('inline/load', 'InlineEditController::load', ['filter' => 'adminAuth']);
    $routes->post('inline/save', 'InlineEditController::save', ['filter' => 'adminAuth']);
    $routes->post('inline/delete', 'InlineEditController::delete', ['filter' => 'adminAuth']);

    $routes->get('/', 'DashboardController::index', ['filter' => 'adminAuth']);

    $routes->get('programs', 'ProgramController::index', ['filter' => 'adminAuth']);
    $routes->get('programs/new', 'ProgramController::new', ['filter' => 'adminAuth']);
    $routes->post('programs', 'ProgramController::create', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('programs/(:num)/edit', 'ProgramController::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('programs/(:num)', 'ProgramController::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('programs/(:num)/delete', 'ProgramController::delete/$1', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('articles', 'ArticleController::index', ['filter' => 'adminAuth']);
    $routes->get('articles/featured', 'ArticleController::featured', ['filter' => 'adminAuth']);
    $routes->post('articles/featured', 'ArticleController::setFeatured', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('articles/new', 'ArticleController::new', ['filter' => 'adminAuth']);
    $routes->post('articles', 'ArticleController::create', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('articles/(:num)/edit', 'ArticleController::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('articles/(:num)', 'ArticleController::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('articles/(:num)/delete', 'ArticleController::delete/$1', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('testimonials', 'TestimonialController::index', ['filter' => 'adminAuth']);
    $routes->get('testimonials/new', 'TestimonialController::new', ['filter' => 'adminAuth']);
    $routes->post('testimonials', 'TestimonialController::create', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('testimonials/(:num)/edit', 'TestimonialController::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('testimonials/(:num)', 'TestimonialController::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('testimonials/(:num)/delete', 'TestimonialController::delete/$1', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('settings', 'SettingController::edit', ['filter' => 'adminAuth']);
    $routes->post('settings', 'SettingController::update', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('legal-docs', 'LegalDocController::index', ['filter' => 'adminAuth']);
    $routes->get('legal-docs/new', 'LegalDocController::new', ['filter' => 'adminAuth']);
    $routes->post('legal-docs', 'LegalDocController::create', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('legal-docs/(:num)/delete', 'LegalDocController::delete/$1', ['filter' => ['adminAuth', 'csrf']]);
});
