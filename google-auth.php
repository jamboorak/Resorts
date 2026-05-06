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

// Check if this is an authorization request
if (isset($_GET['action']) && $_GET['action'] === 'login') { 
    // Generate CSRF token to prevent attacks
    $_SESSION['oauth_state'] = bin2hex(random_bytes(16));
    
    // Build the Google OAuth authorization URL
    $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => GOOGLE_CLIENT_ID,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'state' => $_SESSION['oauth_state'],
        'access_type' => 'online'
    ]);
    
    // Redirect to Google's authorization page
    header('Location: ' . $authUrl);
    exit;
}

// If we're here, show the account selection interface
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in with Google - Villa Soledad Garden Resort</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .auth-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            max-width: 500px;
            width: 100%;
        }

        .auth-header {
            padding: 24px;
            border-bottom: 1px solid #dadce0;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            color: #3c4043;
        }

        .google-logo {
            width: 20px;
            height: 20px;
            background: linear-gradient(45deg, #1f2937 0%, #4f46e5 25%, #f59e0b 50%, #ef4444 75%, #6366f1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: white;
            font-weight: bold;
        }

        .auth-content {
            padding: 24px;
        }

        .resort-branding {
            text-align: center;
            margin-bottom: 32px;
        }

        .resort-logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .resort-name {
            font-size: 24px;
            font-weight: 500;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .resort-message {
            font-size: 14px;
            color: #5f6368;
        }

        .account-header {
            font-size: 32px;
            font-weight: 400;
            color: #202124;
            margin-bottom: 8px;
        }

        .account-subtext {
            font-size: 14px;
            color: #5f6368;
            margin-bottom: 32px;
        }

        .account-subtext a {
            color: #1f2937;
            text-decoration: none;
            font-weight: 500;
        }

        .account-subtext a:hover {
            text-decoration: underline;
        }

        .accounts-list {
            margin-bottom: 24px;
        }

        .account-option {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 8px;
            border: 1px solid #dadce0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            color: inherit;
        }

        .account-option:hover {
            background-color: #f8f9fa;
            border-color: #d3d3d3;
        }

        .account-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .account-info {
            flex: 1;
        }

        .account-name {
            font-size: 16px;
            font-weight: 500;
            color: #202124;
        }

        .account-email {
            font-size: 13px;
            color: #5f6368;
        }

        .account-option.add-account {
            border-color: #dadce0;
            color: #1f2937;
        }

        .add-account-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #dadce0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 12px;
            color: #5f6368;
        }

        .add-account-text {
            font-size: 16px;
            font-weight: 500;
            color: #1f2937;
        }

        .signin-button {
            width: 100%;
            padding: 10px;
            background: #1f2937;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .signin-button:hover {
            background: #0f172a;
        }

        .signin-button:active {
            background: #111827;
        }

        .divider {
            text-align: center;
            margin: 24px 0;
            font-size: 14px;
            color: #5f6368;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            padding: 0 24px 24px;
            font-size: 12px;
            color: #5f6368;
        }

        .footer a {
            color: #1f2937;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <span class="google-logo">G</span>
            <span>Sign in with Google</span>
        </div>

        <div class="auth-content">
            <!-- Resort Branding -->
            <div class="resort-branding">
                <img src="<?php echo SITE_URL; ?>images/logo.jpg" alt="Villa Soledad Garden Resort" class="resort-logo">
                <div class="resort-name">Villa Soledad Garden Resort</div>
                <div class="resort-message">Choose an account to continue</div>
            </div>

            <div class="account-header">Choose an account</div>
            <div class="account-subtext">to continue to <strong>Villa Soledad Garden Resort</strong></div>

            <div class="accounts-list">
                <a href="?action=login" class="account-option">
                    <div class="account-avatar">G</div>
                    <div class="account-info">
                        <div class="account-name">Add a new account</div>
                        <div class="account-email">Use your Google account</div>
                    </div>
                </a>
            </div>

            <div class="footer">
                <span>&copy; 2024 Villa Soledad Garden Resort</span>
                <div>
                    <a href="<?php echo SITE_URL; ?>">Back to Home</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle browser back button
        window.addEventListener('load', function() {
            // Push current state to history
            history.pushState(null, null, location.href);
            
            // Handle back button
            window.addEventListener('popstate', function(event) {
                // Redirect to Google sign-in when back button is pressed
                window.location.href = '<?php echo SITE_URL; ?>google-auth.php?action=login';
            });
        });

        // Store click handler for account selection
        document.addEventListener('DOMContentLoaded', function() {
            const accountOptions = document.querySelectorAll('.account-option');
            accountOptions.forEach(option => {
                option.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Trigger Google OAuth flow
                    window.location.href = this.getAttribute('href');
                });
            });
        });
    </script>
</body>
</html>
