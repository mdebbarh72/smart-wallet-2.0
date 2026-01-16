<?php

$sessionLifetime = 60 * 60 * 24;

session_set_cookie_params([
    'lifetime' => $sessionLifetime,
    'path'     => '/',
    'domain'   => '', 
    'secure'   => false, 
    'httponly' => true,
    'samesite' => 'Strict'
]);

ini_set('session.gc_maxlifetime', $sessionLifetime);

session_start();

require_once '../vendor/autoload.php';

header("Access-Control-Allow-Origin: *");

define('URLROOT', 'http://localhost/smartwallet2.0');

use Ycode\SmartWallet\Core\Router;

$Router = new Router();