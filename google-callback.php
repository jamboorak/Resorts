<?php
require_once 'config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';
require_once 'models/User.php';

// Prevent browser back button caching
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

/**
 * Google OAuth Configuration
 * You need to set these values from Google Cloud Console
 */
define('GOOGLE_CLIENT_ID', 'your-google-client-id-here');
define('GOOGLE_CLIENT_SECRET', 'your-google-client-secret-here');
define('GOOGLE_REDIRECT_URI', SITE_URL . 'google-callback.php');

/**
 * Handle Google OAuth Callback
 */

// Verify CSRF state to prevent attacks
if (!isset($_GET['state']) || $_GET['state'] !== $_SESSION['oauth_state']) {
    die('Invalid state parameter. Possible CSRF attack detected.');
}

// Check for errors from Google
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    $error_description = $_GET['error_description'] ?? 'Unknown error';
    
    // Handle specific errors gracefully
    if ($error === 'access_denied') {
        // User cancelled the authorization - redirect back to Google account selection
        header('Location: ' . SITE_URL . 'google-auth.php');
        exit;
    } else {
        // Other OAuth errors - redirect to Google login page with error message
        $_SESSION['error'] = 'Google sign-in failed: ' . htmlspecialchars($error_description);
        header('Location: ' . SITE_URL . 'google-auth.php?action=login');
        exit;
    }
}

// Check if authorization code is present
if (!isset($_GET['code'])) {
    die('Authorization code not received from Google.');
}

$code = $_GET['code'];

try {
    // Exchange authorization code for access token
    $tokenUrl = 'https://oauth2.googleapis.com/token';
    $tokenData = [
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'code' => $code,
        'grant_type' => 'authorization_code',
        'redirect_uri' => GOOGLE_REDIRECT_URI
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $tokenUrl);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($tokenData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception('Failed to obtain access token from Google');
    }

    $tokenResponse = json_decode($response, true);
    
    if (!isset($tokenResponse['access_token'])) {
        throw new Exception('No access token in response');
    }

    $accessToken = $tokenResponse['access_token'];

    // Get user info using access token
    $userInfoUrl = 'https://www.googleapis.com/oauth2/v1/userinfo?alt=json&access_token=' . urlencode($accessToken);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $userInfoUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $userInfoResponse = curl_exec($ch);
    curl_close($ch);

    $userInfo = json_decode($userInfoResponse, true);

    if (!isset($userInfo['email'])) {
        throw new Exception('Failed to retrieve user information from Google');
    }

    // Initialize database and user model
    $database = new Database();
    $user = new User($database);

    // Extract user information
    $googleId = $userInfo['id'];
    $email = $userInfo['email'];
    $name = $userInfo['name'] ?? explode('@', $email)[0];
    $avatar = $userInfo['picture'] ?? '';

    // Check if user exists with this Google account
    $existingUser = $user->getUserBySocialAccount('google', $googleId);

    if ($existingUser) {
        // User exists, log them in
        $_SESSION['user_id'] = $existingUser['id'];
        $_SESSION['user_email'] = $existingUser['email'];
        $_SESSION['user_name'] = $existingUser['fullname'];
        $_SESSION['user_role'] = $existingUser['role'] ?? 'user';
        $_SESSION['login_method'] = 'google';
        $_SESSION['logged_in'] = true;

        // Update last login
        $user->updateLastLogin($existingUser['id']);

        // Redirect to appropriate page
        $redirectUrl = (isset($existingUser['role']) && $existingUser['role'] === 'admin') ? 'admin/dashboard.php' : 'index.php';
        header('Location: ' . SITE_URL . $redirectUrl);
        exit;
    } else {
        // Check if user exists with same email (from traditional login)
        $emailUser = $user->getUserByEmail($email);

        if ($emailUser) {
            // Link Google account to existing email account
            $user->linkSocialAccount($emailUser['id'], 'google', $googleId, $avatar);
            
            // Log them in
            $_SESSION['user_id'] = $emailUser['id'];
            $_SESSION['user_email'] = $emailUser['email'];
            $_SESSION['user_name'] = $emailUser['fullname'];
            $_SESSION['user_role'] = $emailUser['role'] ?? 'user';
            $_SESSION['login_method'] = 'google';
            $_SESSION['logged_in'] = true;

            // Update last login
            $user->updateLastLogin($emailUser['id']);

            header('Location: ' . SITE_URL . 'index.php');
            exit;
        }

        // Create new user account with Google information
        $newUserData = [
            'name' => $name,
            'email' => $email,
            'google_id' => $googleId,
            'avatar' => $avatar,
            'email_verified' => 1, // Google accounts are automatically verified
            'registration_method' => 'google'
        ];

        $userId = $user->createSocialUser($newUserData);

        if ($userId) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'user';
            $_SESSION['login_method'] = 'google';
            $_SESSION['logged_in'] = true;

            header('Location: ' . SITE_URL . 'index.php');
            exit;
        } else {
            throw new Exception('Failed to create user account');
        }
    }

} catch (Exception $e) {
    // Store error and redirect to home with error message
    $_SESSION['error'] = $e->getMessage();
    header('Location: ' . SITE_URL . 'index.php');
    exit;
}
?>
