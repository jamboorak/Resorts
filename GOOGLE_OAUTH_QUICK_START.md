# Quick Google OAuth Setup Guide

## What You Need to Do

### 1. Get Google Credentials

1. Go to: https://console.cloud.google.com/
2. Create a new project called "Villa Soledad"
3. Enable these APIs:
   - Google+ API
   - Google Identity Services API
4. Create OAuth 2.0 Credentials:
   - Type: Web application
   - Add `http://localhost/restorts` to JavaScript origins
   - Add `http://localhost/restorts/google-callback.php` to redirect URIs
   - Copy your **Client ID** and **Client Secret**

### 2. Update Configuration Files

Update these two files with your credentials:

**File 1: `google-auth.php`**
```php
define('GOOGLE_CLIENT_ID', 'YOUR_ACTUAL_CLIENT_ID_HERE.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'YOUR_ACTUAL_CLIENT_SECRET_HERE');
```

**File 2: `google-callback.php`**
```php
define('GOOGLE_CLIENT_ID', 'YOUR_ACTUAL_CLIENT_ID_HERE.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'YOUR_ACTUAL_CLIENT_SECRET_HERE');
```

### 3. Test It

1. Go to: `http://localhost/restorts/`
2. Click the **Login** button
3. Click **Sign in with Google**
4. You should see the account selection screen with Villa Soledad branding
5. Click to proceed with Google OAuth

## Important Notes

- **Credentials are case-sensitive** - Copy exactly from Google Cloud Console
- **URLs must match exactly** - Check your redirect URIs in Google Cloud Console
- **For Production**: Update URLs to use HTTPS and your domain name
- **Never share your Client Secret** - Keep it private

## Files Created/Modified

- ✅ `google-auth.php` - Account selection interface
- ✅ `google-callback.php` - OAuth callback handler  
- ✅ `includes/header.php` - Updated login button
- ✅ `GOOGLE_OAUTH_SETUP.md` - Detailed setup guide

## Troubleshooting

If clicking Login doesn't work:
1. Check browser console (F12) for errors
2. Check that credentials are in both PHP files
3. Clear browser cookies
4. Verify Google Cloud Console redirect URI is exact match

## Next Steps

Once Google login is working, you can:
1. Set up Facebook login similarly
2. Customize the account selection UI
3. Add more authentication methods
4. Set up email verification (optional)
