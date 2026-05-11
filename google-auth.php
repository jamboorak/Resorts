<?php
/**
 * Google OAuth Configuration
 * You need to set these values from Google Cloud Console
 */

// Include configuration first to define SITE_URL
require_once 'config/config.php';

define('GOOGLE_CLIENT_ID', $_ENV['GOOGLE_CLIENT_ID'] ?? 'your-google-client-id');
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET'] ?? 'your-google-client-secret');
define('GOOGLE_REDIRECT_URI', SITE_URL . 'google-callback.php');

/**
 * Google OAuth Login Handler
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Generate a random state for CSRF protection
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));

// Google OAuth URL
$google_oauth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
    'client_id' => GOOGLE_CLIENT_ID,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $_SESSION['oauth_state'],
    'access_type' => 'offline',
    'prompt' => 'select_account consent'
]);

// Redirect directly to Google OAuth without showing an intermediate page
header('Location: ' . $google_oauth_url);
exit;
?>