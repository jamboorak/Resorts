# Google OAuth Setup Guide for Villa Soledad Garden Resort

## Overview
This guide will help you set up Google Sign-In authentication for the Villa Soledad Garden Resort booking system.

## Prerequisites
- Google account
- Access to Google Cloud Console
- PHP cURL extension enabled (usually enabled by default)

## Step-by-Step Setup

### 1. Create a Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Click on the project dropdown at the top
3. Click **NEW PROJECT**
4. Enter project name: `Villa Soledad Garden Resort`
5. Click **CREATE**
6. Wait for the project to be created

### 2. Enable Required APIs

1. In the Google Cloud Console, go to **APIs & Services** → **Library**
2. Search for **Google+ API**
3. Click on it and select **ENABLE**
4. Search for **Google Identity Services API**
5. Click on it and select **ENABLE**

### 3. Create OAuth 2.0 Credentials

1. Go to **APIs & Services** → **Credentials**
2. Click **+ CREATE CREDENTIALS** → **OAuth client ID**
3. If prompted, configure the OAuth consent screen first:
   - User Type: **External** (for testing)
   - Click **CREATE**
   - Fill in the form:
     - **App name**: Villa Soledad Garden Resort
     - **User support email**: your-email@example.com
     - **Developer contact**: your-email@example.com
   - Click **SAVE AND CONTINUE**
   - On Scopes page, click **SAVE AND CONTINUE**
   - On Summary page, click **BACK TO DASHBOARD**

4. Return to creating OAuth client ID:
   - Click **+ CREATE CREDENTIALS** → **OAuth client ID**
   - **Application type**: Web application
   - **Name**: Villa Soledad Web Client

5. Add Authorized JavaScript origins:
   - Click **+ ADD URI**
   - Add: `http://localhost/restorts`
   - Add: `http://localhost`
   - For production, add your domain: `https://yourdomain.com`

6. Add Authorized redirect URIs:
   - Click **+ ADD URI**
   - Add: `http://localhost/restorts/google-callback.php`
   - For production: `https://yourdomain.com/google-callback.php`

7. Click **CREATE**
8. Copy your **Client ID** and **Client Secret**

### 4. Configure the Application

1. Open `google-auth.php` in a text editor
2. Replace:
   ```php
   define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com');
   define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
   ```
   With your actual credentials from step 3

3. Open `google-callback.php` 
4. Replace the same constants with your credentials

### 5. Test the Integration

1. Open your browser and go to: `http://localhost/restorts/`
2. Click the **Login** button in the header
3. Click **Sign in with Google**
4. You should see the account selection screen with:
   - Villa Soledad Garden Resort logo and name
   - Google account selection interface
   - Option to add a new account
5. Click **Add a new account** to proceed with Google OAuth
6. Log in with your Google account
7. Grant permissions to the application
8. You should be redirected to the home page logged in

### 6. User Account Creation

When a user signs in with Google:
- If they have an existing account with the same email, their Google account is linked
- If they don't have an account, a new one is automatically created
- All Google-authenticated accounts are automatically verified

## Important Security Notes

### For Production

1. **Never share your Client Secret** - Keep it private
2. **Always use HTTPS** - Update `GOOGLE_REDIRECT_URI` to use `https://`
3. **Update Google Cloud Console** - Add your production domain to both:
   - Authorized JavaScript origins
   - Authorized redirect URIs
4. **Enable OAuth consent screen** for production:
   - Change to **Internal** if only company users
   - Complete all required verification fields

### Database Requirements

Make sure your `users` table has the following columns:
- `id` (primary key)
- `email` (unique)
- `name`
- `social_provider` (google/facebook)
- `social_id`
- `avatar_url`
- `is_verified` (boolean)
- `created_at`
- `updated_at`

Run the database migration if needed:
```bash
php update_database_social_login.php
```

## Troubleshooting

### Issue: "Invalid state parameter"
- Clear browser cookies and cache
- Make sure session is properly initialized
- Check that `session_start()` is called before using `$_SESSION`

### Issue: "Failed to obtain access token"
- Verify Client ID and Secret are correct
- Check that cURL is enabled in PHP
- Make sure redirect URI matches in Google Cloud Console

### Issue: User not created after login
- Check database connection
- Verify User model has `createSocialUser()` method
- Check database permissions

### Issue: "Authorization code not received"
- Verify authorized redirect URIs in Google Cloud Console
- Check that your site URL in the app matches the configured one
- Clear cookies and try again

## Files Modified/Created

- `google-auth.php` - Account selection interface
- `google-callback.php` - OAuth callback handler
- `includes/header.php` - Updated login button redirect

## Additional Resources

- [Google OAuth 2.0 Documentation](https://developers.google.com/identity/protocols/oauth2)
- [Google Cloud Console](https://console.cloud.google.com/)
- [Google Sign-In Setup](https://developers.google.com/identity)

## Support

If you encounter issues:
1. Check the browser console for JavaScript errors
2. Check the server error logs
3. Verify all configuration steps were completed
4. Test with a fresh Google account

---
Last Updated: April 2024
