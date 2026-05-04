# Admin Access Setup

## Overview
The admin system now requires secure authentication before accessing the admin dashboard. Only users with admin role can access administrative functions.

## Admin User Creation
An admin user has been automatically created with the following credentials:

- **Email**: admin@villasoledad.com
- **Password**: admin123
- **Role**: admin

⚠️ **IMPORTANT**: Change the default password immediately after first login for security!

## Admin Login Process
1. Navigate to `admin/login.php`
2. Enter admin email and password
3. Click "Login to Dashboard"
4. Access admin dashboard with full administrative privileges

## Security Features
- **Role-based Access**: Only users with `role = 'admin'` can access admin areas
- **Session Management**: Admin sessions are properly managed and isolated
- **Secure Logout**: Admin logout clears all session data
- **Password Verification**: Uses secure password hashing

## File Structure
```
admin/
├── login.php              # Admin login form
├── process_admin_login.php # Admin login processing
├── dashboard.php          # Admin dashboard (secured)
├── logout.php             # Admin logout script
└── ...

create_admin.php           # Admin user creation script (run once)
```

## Database Schema
The `users` table includes a `role` field:
```sql
role ENUM('user', 'admin') DEFAULT 'user'
```

## Usage
1. Access admin login: `http://localhost/restorts/admin/login.php`
2. Login with admin credentials
3. Access dashboard and manage the system
4. Logout using the "Logout" link in the header

## Security Notes
- Never share admin credentials
- Change default password immediately
- Use strong, unique passwords
- Log out after administrative tasks
- Monitor admin access logs