<?php
// public/index.php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Database;

// Basic Error Handling
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session Start
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']), // True if HTTPS
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_start();

// Initialize Router
$router = new Router();

// Load Routes
$router->get('/login', 'AuthController@login');
$router->post('/auth/authenticate', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');

$router->get('/', 'DashboardController@index');
$router->get('/jobs', 'JobController@index');
$router->post('/jobs/search', 'JobController@search');
$router->get('/applications', 'ApplicationController@index');
$router->post('/applications/store', 'ApplicationController@store');
$router->post('/applications/status', 'ApplicationController@updateStatus');
$router->get('/profile', 'ProfileController@index');
$router->post('/profile/update', 'ProfileController@update');

// Dispatch
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Remove trailing slash if provided
$uri = rtrim($uri, '/');
if ($uri === '') $uri = '/';

$router->dispatch($uri, $_SERVER['REQUEST_METHOD']);
