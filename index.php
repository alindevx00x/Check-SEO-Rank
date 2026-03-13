<?php

/**
 * Check SEO Rank - Application Bootstrap
 * All requests routed here via .htaccess
 */

// Load configs
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

error_reporting(APP_ENV === 'production' ? 0 : E_ALL);
ini_set('display_errors', APP_ENV === 'production' ? 0 : 1);

define('ROOT_PATH', __DIR__);


// Start session
session_name(SESSION_NAME);
session_start();

// Autoload core classes
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Router.php';
require_once __DIR__ . '/app/Core/Controller.php';
require_once __DIR__ . '/app/Core/Auth.php';
require_once __DIR__ . '/app/Core/CSRF.php';
require_once __DIR__ . '/app/Helpers/functions.php';

// Routes
$router = new Router();
require_once __DIR__ . '/routes/web.php';

// Dispatch
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
