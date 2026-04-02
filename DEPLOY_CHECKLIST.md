# Infinity Free Deployment Checklist ✅

## Pre-Deployment (Local Testing)

- [ ] Test your site locally: `php -S localhost:8000`
- [ ] Test login with demo credentials
- [ ] Test adding a farmer
- [ ] Test recording a delivery
- [ ] Test dashboard and reports
- [ ] Check all links work
- [ ] Verify database_setup.sql is complete

---

## Infinity Free Setup

### Account & Hosting
- [ ] Sign up at infinityfree.net
- [ ] Create free hosting account
- [ ] Get your domain (e.g., `yourname.infinityfreeapp.com`)
- [ ] Bookmark cPanel URL
- [ ] Note your FTP/File Manager access

### Database Setup
- [ ] Create MySQL database in cPanel
- [ ] Create MySQL user with password
- [ ] Add user to database
- [ ] Grant ALL PRIVILEGES
- [ ] **SAVE these credentials:**
  - [ ] Database name: `if0_XXXXXXX_maize_db`
  - [ ] Username: `if0_XXXXXXX_maize_user`
  - [ ] Password: (your password)

---

## File Preparation

- [ ] Copy `config.php` to backup
- [ ] Update `config.php` with Infinity Free credentials
- [ ] Review `config-infinity-free-example.php` as reference
- [ ] Remove any test/debug files
- [ ] Check .gitignore to avoid uploading sensitive files
- [ ] Verify all PHP files are readable (not .bak)

---

## File Upload

### Choose One Method:

**Option A - File Manager (Easier)**
- [ ] Open cPanel
- [ ] Click "File Manager"
- [ ] Navigate to `public_html` folder
- [ ] Upload all project files

**Option B - FTP (More Control)**
- [ ] Download FileZilla or similar
- [ ] Get FTP credentials from cPanel
- [ ] Connect to ftpupload.net
- [ ] Upload files to `/htdocs` folder
- [ ] Verify file permissions (644 for .php)

### Files to Upload
- [ ] index.php
- [ ] config.php (updated)
- [ ] dashboard.php
- [ ] add_farmer.php
- [ ] add_delivery.php
- [ ] delivery_history.php
- [ ] reports.php
- [ ] manage_deliveries.php
- [ ] system_status.php
- [ ] logout.php
- [ ] style.css
- [ ] script.js
- [ ] database_setup.sql (optional - only for reference)
- [ ] Other supporting files

---

## Database Import

- [ ] Open phpMyAdmin from cPanel
- [ ] Select your database (left panel)
- [ ] Click "Import" tab
- [ ] Upload `database_setup.sql`
- [ ] Click "Go" or "Execute"
- [ ] Verify tables were created (check "Structure" tab)
- [ ] Verify tables:
  - [ ] `users`
  - [ ] `farmers`
  - [ ] `deliveries`
  - [ ] Others...

---

## Add Demo Users

In phpMyAdmin:
- [ ] Click `users` table
- [ ] Click "Insert" tab
- [ ] Add admin user:
  - [ ] username: `admin`
  - [ ] email: `admin@example.com`
  - [ ] password: `admin123`
  - [ ] full_name: `Administrator`
  - [ ] phone_number: `0700000000`
  - [ ] role: `admin`

- [ ] Add regular user:
  - [ ] username: `user`
  - [ ] email: `user@example.com`
  - [ ] password: `user123`
  - [ ] full_name: `Regular User`
  - [ ] phone_number: `0700000001`
  - [ ] role: `user`

- [ ] Verify users appear in table

---

## Testing Live Site

- [ ] Visit your domain in browser
- [ ] Check homepage loads properly
- [ ] Test login with admin/admin123
- [ ] Verify dashboard displays
- [ ] Test adding a farmer
- [ ] Test recording a delivery
- [ ] Check all pages load without 404 errors
- [ ] Test navigation menu
- [ ] Test logout functionality
- [ ] Check responsive design on mobile

---

## Post-Deployment

### Security
- [ ] Delete example/test files
- [ ] Set proper file permissions (644 for .php)
- [ ] Verify HTTPS is working (.infinityfreeapp.com uses auto-SSL)
- [ ] Never share database password
- [ ] Review error logs in cPanel if issues arise

### Maintenance
- [ ] Bookmark cPanel login
- [ ] Set reminder to back up database monthly
- [ ] Monitor storage/bandwidth usage
- [ ] Keep local copy of all files
- [ ] Document any custom changes

### Backups
- [ ] Download local copy of all uploaded files
- [ ] Export database from phpMyAdmin
- [ ] Store backups in safe location
- [ ] Test restoration process

---

## Troubleshooting Checklist

If it doesn't work:

**Blank Page or 500 Error**
- [ ] Check error logs in cPanel → Error Logs
- [ ] Verify config.php database credentials
- [ ] Test database connection
- [ ] Check PHP version (should support PDO)
- [ ] Review syntax errors in .php files

**Database Connection Failed**
- [ ] Verify database name in cPanel
- [ ] Check username and password match exactly
- [ ] Confirm user added to database
- [ ] Check user has ALL PRIVILEGES
- [ ] Verify database was created successfully

**Missing Tables**
- [ ] Go to phpMyAdmin
- [ ] Select your database
- [ ] Click "Import" tab
- [ ] Upload database_setup.sql
- [ ] Click "Go" to execute

**Login Page Appears but Login Fails**
- [ ] Verify demo users were added
- [ ] Check users table has data
- [ ] Verify table structure matches expected
- [ ] Check password stored correctly

**Files Not Uploading**
- [ ] Verify file manager/FTP permissions
- [ ] Try uploading one file at a time
- [ ] Check file sizes (cPanel has limits)
- [ ] Ensure using correct folder (public_html or htdocs)

---

## Final Verification

Before declaring success:

- [ ] Site is accessible at your domain
- [ ] Login works with test credentials
- [ ] Can navigate all pages without errors
- [ ] Database operations work (add farmer, record delivery)
- [ ] Reports/dashboard display data
- [ ] No error messages in console (F12)
- [ ] Mobile version is responsive
- [ ] HTTPS is working (padlock icon visible)

---

## Getting Help

**If you get stuck:**

1. Check **DEPLOY_INFINITY_FREE.md** (comprehensive guide)
2. Check **INFINITY_FREE_QUICK.md** (quick reference)
3. Visit [Infinity Free Help](https://support.infinityfree.net)
4. Check [cPanel Documentation](https://docs.cpanel.net)
5. Review error logs in cPanel

---

**Congratulations! Your site should now be live! 🎉**

Remember to regularly back up your database and files!
