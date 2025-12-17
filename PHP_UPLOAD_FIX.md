# PHP Upload Size Limit Fix

## Problem
`PostTooLargeException` occurs when uploaded files exceed PHP's upload limits.

## Solution for XAMPP (Windows)

### Method 1: Edit php.ini (Recommended)

1. Open XAMPP Control Panel
2. Click "Config" next to Apache
3. Select "PHP (php.ini)"
4. Find and update these values:
   ```ini
   upload_max_filesize = 20M
   post_max_size = 25M
   max_execution_time = 300
   max_input_time = 300
   ```
5. Save the file
6. Restart Apache in XAMPP Control Panel

### Method 2: Create php.ini in public folder (Alternative)

If Method 1 doesn't work, create a `php.ini` file in `public/` directory with:
```ini
upload_max_filesize = 20M
post_max_size = 25M
max_execution_time = 300
max_input_time = 300
```

### Method 3: .htaccess (Already Added)

The `.htaccess` file in `public/` directory has been updated with PHP configuration.
Note: This only works if `mod_php` is enabled in Apache.

## Current File Size Limits in Application

- **Resume/CV Upload**: 2MB (2048 KB)
- **Payslip Upload**: 2MB (2048 KB)
- **Blog Image Upload**: 15MB (15048 KB)
- **Settings Logo**: 2MB (2048 KB)
- **Certification Document**: No explicit limit (uses PHP defaults)

## Verification

After making changes, verify the limits by:
1. Creating a PHP info file: `public/phpinfo.php`
   ```php
   <?php phpinfo(); ?>
   ```
2. Visit: `http://localhost/staff_portal/phpinfo.php`
3. Search for `upload_max_filesize` and `post_max_size`
4. Delete `phpinfo.php` after verification (security)

## Important Notes

- `post_max_size` must be **larger** than `upload_max_filesize`
- Changes require Apache restart
- For production servers, contact your hosting provider to increase limits

