<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'HomeController::index');
$routes->get('about', 'AboutController::index');
$routes->get('projects', 'ProjectController::index');
$routes->get('projects/(:segment)', 'ProjectController::show/$1');
$routes->get('api/projects/(:num)/case-studies', 'ProjectController::caseStudies/$1');
$routes->get('experience', 'ExperienceController::index');
$routes->get('contact', 'ContactController::index');
$routes->post('contact', 'ContactController::submit');
$routes->get('sitemap.xml', 'SeoController::sitemap');
$routes->get('robots.txt', 'SeoController::robots');
$routes->get('uploads/(:any)', 'UploadController::serve/$1');

$routes->group('admin', static function (RouteCollection $routes) {
    $routes->get('login', 'Admin\AuthController::login', ['filter' => 'guest']);
    $routes->post('login', 'Admin\AuthController::attempt', ['filter' => 'guest']);
    $routes->get('logout', 'Admin\AuthController::logout');

    $routes->get('/', 'Admin\DashboardController::index', ['filter' => 'auth']);

    $routes->get('profile', 'Admin\AdminProfileController::index', ['filter' => 'auth']);
    $routes->post('profile', 'Admin\AdminProfileController::update', ['filter' => 'auth']);

    $routes->get('about', 'Admin\AdminAboutController::index', ['filter' => 'auth']);
    $routes->post('about', 'Admin\AdminAboutController::update', ['filter' => 'auth']);

    $routes->get('experience', 'Admin\AdminExperienceController::index', ['filter' => 'auth']);
    $routes->get('experience/create', 'Admin\AdminExperienceController::create', ['filter' => 'auth']);
    $routes->post('experience', 'Admin\AdminExperienceController::store', ['filter' => 'auth']);
    $routes->get('experience/(:num)/edit', 'Admin\AdminExperienceController::edit/$1', ['filter' => 'auth']);
    $routes->post('experience/(:num)', 'Admin\AdminExperienceController::update/$1', ['filter' => 'auth']);
    $routes->post('experience/(:num)/delete', 'Admin\AdminExperienceController::delete/$1', ['filter' => 'auth']);
    $routes->post('experience/reorder', 'Admin\AdminExperienceController::reorder', ['filter' => 'auth']);

    $routes->get('projects', 'Admin\AdminProjectController::index', ['filter' => 'auth']);
    $routes->get('projects/create', 'Admin\AdminProjectController::create', ['filter' => 'auth']);
    $routes->post('projects', 'Admin\AdminProjectController::store', ['filter' => 'auth']);
    $routes->get('projects/(:num)/edit', 'Admin\AdminProjectController::edit/$1', ['filter' => 'auth']);
    $routes->post('projects/(:num)', 'Admin\AdminProjectController::update/$1', ['filter' => 'auth']);
    $routes->post('projects/(:num)/delete', 'Admin\AdminProjectController::delete/$1', ['filter' => 'auth']);
    $routes->post('projects/reorder', 'Admin\AdminProjectController::reorder', ['filter' => 'auth']);
    $routes->post('projects/case-study/(:num)/delete', 'Admin\AdminProjectController::deleteCaseStudy/$1', ['filter' => 'auth']);
    $routes->post('projects/gallery/(:num)/delete', 'Admin\AdminProjectController::deleteGallery/$1', ['filter' => 'auth']);

    $routes->get('skills', 'Admin\AdminSkillController::index', ['filter' => 'auth']);
    $routes->get('skills/create', 'Admin\AdminSkillController::create', ['filter' => 'auth']);
    $routes->post('skills', 'Admin\AdminSkillController::store', ['filter' => 'auth']);
    $routes->get('skills/(:num)/edit', 'Admin\AdminSkillController::edit/$1', ['filter' => 'auth']);
    $routes->post('skills/(:num)', 'Admin\AdminSkillController::update/$1', ['filter' => 'auth']);
    $routes->post('skills/(:num)/delete', 'Admin\AdminSkillController::delete/$1', ['filter' => 'auth']);
    $routes->post('skills/reorder', 'Admin\AdminSkillController::reorder', ['filter' => 'auth']);

    $routes->get('software', 'Admin\AdminSoftwareController::index', ['filter' => 'auth']);
    $routes->get('software/create', 'Admin\AdminSoftwareController::create', ['filter' => 'auth']);
    $routes->post('software', 'Admin\AdminSoftwareController::store', ['filter' => 'auth']);
    $routes->get('software/(:num)/edit', 'Admin\AdminSoftwareController::edit/$1', ['filter' => 'auth']);
    $routes->post('software/(:num)', 'Admin\AdminSoftwareController::update/$1', ['filter' => 'auth']);
    $routes->post('software/(:num)/delete', 'Admin\AdminSoftwareController::delete/$1', ['filter' => 'auth']);
    $routes->post('software/reorder', 'Admin\AdminSoftwareController::reorder', ['filter' => 'auth']);

    $routes->get('social', 'Admin\AdminSocialController::index', ['filter' => 'auth']);
    $routes->post('social', 'Admin\AdminSocialController::store', ['filter' => 'auth']);
    $routes->post('social/(:num)', 'Admin\AdminSocialController::update/$1', ['filter' => 'auth']);
    $routes->post('social/(:num)/delete', 'Admin\AdminSocialController::delete/$1', ['filter' => 'auth']);
    $routes->post('social/reorder', 'Admin\AdminSocialController::reorder', ['filter' => 'auth']);

    $routes->get('messages', 'Admin\AdminMessageController::index', ['filter' => 'auth']);
    $routes->post('messages/(:num)/delete', 'Admin\AdminMessageController::delete/$1', ['filter' => 'auth']);

    $routes->get('settings', 'Admin\AdminSettingsController::index', ['filter' => 'auth']);
    $routes->post('settings', 'Admin\AdminSettingsController::update', ['filter' => 'auth']);
});
