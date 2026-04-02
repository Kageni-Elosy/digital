# Deploy to Infinity Free (FREE PHP + MySQL Hosting)

## ✅ Why Infinity Free?

- **Completely FREE** (no credit card needed)
- **PHP 8.x support** ✓
- **MySQL database** ✓
- **FTP/SFTP access** ✓
- **No ads** on your site ✓
- **Perfect for this project** ✓

---

## Step-by-Step Deployment

### Step 1: Sign Up for Infinity Free

1. Go to [infinityfree.net](https://www.infinityfree.net)
2. Click **"Sign Up Free"**
3. Fill in your email and password
4. Verify your email address
5. You're done with signup!

---

### Step 2: Create Your Account & Get Free Hosting

1. After login, click **"Create New Account"** or **"Get Hosting"**
2. Choose:
   - **Domain:** Pick any available subdomain (e.g., `maizerecord.infinityfreeapp.com`)
   - Or use your own domain
3. Click **"Continue"**
4. Confirm - Your hosting is created instantly!

---

### Step 3: Access Your Control Panel

1. From dashboard, click **"Manage Account"** next to your hosting
2. You'll see the **cPanel** (Infinity Free's control panel)
3. Bookmark this URL - you'll use it often!

---

### Step 4: Create MySQL Database

In **cPanel**:

1. Find **"MySQL Databases"** icon
2. Click it
3. Under "Create New Database":
   - **Database Name:** `maize_db` (or any name)
   - Click **"Create Database"**
4. Under "MySQL Users":
   - **Username:** Create a username (e.g., `maize_user`)
   - **Password:** Create a strong password
   - Click **"Create User"**
5. Under "Add User to Database":
   - Select your user and database
   - Click **"Add"**
   - Select **ALL PRIVILEGES**

**Save these credentials!**

---

### Step 5: Upload Your Project Files

#### Option A: Using FTP (Easiest)

1. In cPanel, find **"FTP Accounts"**
2. Click **"Configure FTP Client"** or get credentials
3. Download FTP client:
   - **FileZilla** (free) - [filezilla-project.org](https://filezilla-project.org)
   - **Cyberduck** (free) - [cyberduck.io](https://cyberduck.io)

4. In FileZilla, connect with:
   - **Host:** `ftpupload.net` (given in cPanel)
   - **Username:** Your FTP username
   - **Password:** Your FTP password
   - **Port:** 21

5. Navigate to the `/htdocs` folder

6. Upload all your files there

#### Option B: Using File Manager (Easier)

1. In cPanel, click **"File Manager"**
2. Go to **"public_html"** folder
3. Upload your files directly

---

### Step 6: Update config.php

Edit your `config.php` with the database credentials:

```php
<?php
$host = "localhost";
$dbname = "if0_XXXXXXX_maize_db";  // From cPanel
$username = "if0_XXXXXXX_maize_user";  // From cPanel
$password = "your_strong_password";  // You set this

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```

---

### Step 7: Import Database Schema

1. In cPanel, find **"phpMyAdmin"**
2. Click it
3. Click your database name (left panel)
4. Click **"Import"** tab
5. Upload your `database_setup.sql` file
6. Click **"Go"**

The tables will be created automatically! ✓

---

### Step 8: Add Demo Users (Optional)

In phpMyAdmin:

1. Click your database
2. Click the **"users"** table
3. Click **"Insert"** tab
4. Add these demo users:

```
Username: admin | Email: admin@example.com | Password: admin123
Username: user | Email: user@example.com | Password: user123
Username: manager | Email: manager@example.com | Password: manager123
```

---

### Step 9: Test Your Site 🎉

Visit your domain:
```
https://yourdomain.infinityfreeapp.com
```

Login with:
- **Username:** `admin`
- **Password:** `admin123`

---

## Troubleshooting

### "Error: Database Connection Failed"

**Solution:**
1. Check database name in cPanel (includes prefix like `if0_XXXXXXX_`)
2. Copy EXACT name to config.php
3. Check password is correct
4. Verify MySQL user has permission (ALL PRIVILEGES)

### "Table doesn't exist" Error

**Solution:**
1. Go to phpMyAdmin
2. Select your database
3. Click **"Import"**
4. Upload `database_setup.sql`
5. Click **"Go"**

### "500 Internal Server Error"

**Solution:**
1. Check config.php for PHP syntax errors
2. Ensure database connection is working
3. Check file permissions (should be 644 for .php files)
4. In cPanel, click "Apache Handlers" and check PHP version

---

## File Structure After Upload

```
public_html/
├── index.php              ✓
├── config.php             ✓ (updated with cPanel credentials)
├── dashboard.php          ✓
├── add_farmer.php         ✓
├── add_delivery.php       ✓
├── delivery_history.php   ✓
├── reports.php            ✓
├── logout.php             ✓
├── style.css              ✓
├── script.js              ✓
├── database_setup.sql     ✓
├── .gitignore             ✓
└── Other files...
```

---

## Managing Your Site

### Update Files Later

1. Connect via FTP (FileZilla)
2. Edit local files
3. Upload new versions (it replaces old ones)
4. Done! Site updates automatically

### Backup Your Database

1. Go to phpMyAdmin
2. Click your database
3. Click **"Export"**
4. Click **"Go"**
5. Downloads as `.sql` file

### Check Site Statistics

In cPanel:
- **Disk Usage**
- **Bandwidth Usage**
- **Traffic Stats**

---

## Tips & Best Practices

✅ **DO:**
- Regularly back up your database
- Keep PHP files updated
- Check error logs in cPanel
- Use HTTPS (Infinity Free provides SSL)

❌ **DON'T:**
- Upload unnecessary files (use .gitignore)
- Share database passwords
- Ignore security warnings in cPanel
- Upload huge media files (use limit: 100GB/month)

---

## Performance Optimization

For better speed on Infinity Free:

1. **Enable Compression** (cPanel → Apache Handlers)
2. **Cache Files** (add to .htaccess):

```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

3. **Optimize Images** (compress before upload)

---

## FAQs

**Q: Is it really free?**
A: Yes! 100% free. No hidden fees ever.

**Q: Can I use my own domain?**
A: Yes! Go to cPanel → Addon Domains

**Q: How much storage do I get?**
A: 5GB free storage (usually enough for this project)

**Q: What's the traffic limit?**
A: 100GB/month (more than enough for small projects)

**Q: Can I upgrade later?**
A: Yes, but Infinity Free is free forever unless you want premium features

**Q: How do I back up my data?**
A: Use phpMyAdmin Export (database) + FTP download (files)

---

## Summary

1. ✅ Sign up at infinityfree.net
2. ✅ Create hosting account (instant!)
3. ✅ Create MySQL database in cPanel
4. ✅ Update config.php with credentials
5. ✅ Upload files via FTP
6. ✅ Import database_setup.sql
7. ✅ Visit your domain and test
8. ✅ Done! Your site is live 🚀

---

**Questions?** 
- Infinity Free Help: [support.infinityfree.net](https://support.infinityfree.net)
- cPanel Tutorials: [infinityfree.net/tutorials](https://www.infinityfree.net)
