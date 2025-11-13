<?php
/**
 * Cronoleo AI Backend - Entry Point
 * PHP Yii2 Application
 */

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load Yii2 (assuming composer installation)
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/yiisoft/yii2/Yii.php';

// Configuration
$config = require __DIR__ . '/config/web.php';

// Run application
(new yii\web\Application($config))->run();
