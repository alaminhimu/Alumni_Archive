<?php
// Set to false once the site is live on your real host.
// Keeping this true locally helps you see errors while developing.
define('DEVELOPMENT_MODE', true);

if (DEVELOPMENT_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Basic security headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
