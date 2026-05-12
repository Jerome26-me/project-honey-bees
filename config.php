<?php
// Database configuration — adjust if your XAMPP MySQL uses different creds
define('DB_HOST', 'localhost');
define('DB_NAME', 'honeybee_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Membership tier pricing
define('TIER_FEES', [
  'BASIC'    => 0,
  'STANDARD' => 5,
  'PREMIUM'  => 30,
]);

// Google OAuth — fill in from https://console.cloud.google.com/
define('GOOGLE_CLIENT_ID',     'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
define('GOOGLE_REDIRECT_URI',  'http://localhost/honeybee/google_callback.php');

// Site
define('SITE_NAME', 'HoneyBee Co.');
