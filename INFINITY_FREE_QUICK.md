# Quick Start: Infinity Free Deployment

## 5 Simple Steps

### 1️⃣ Sign Up (2 minutes)
Visit [infinityfree.net](https://www.infinityfree.net) → Click "Sign Up Free"

### 2️⃣ Create Hosting Account (1 minute)
- Choose domain: `yourname.infinityfreeapp.com`
- Click "Create Account"
- Done!

### 3️⃣ Create Database (3 minutes)

In **cPanel**:
1. Click **"MySQL Databases"**
2. Create database: `maize_db`
3. Create user: `maize_user` with password
4. Add user to database with ALL PRIVILEGES

**Note:** Your database name will look like: `if0_XXXXXXX_maize_db`

### 4️⃣ Upload Your Files (5 minutes)

**Option A - Using File Manager:**
1. In cPanel → Click **"File Manager"**
2. Go to `public_html` folder
3. Upload all `.php`, `.css`, `.js`, `.sql` files
4. Edit `config.php` with your database credentials

**Option B - Using FTP (FileZilla):**
1. Download FileZilla
2. In cPanel → Get FTP credentials
3. Connect with FileZilla
4. Upload files to `/htdocs`

### 5️⃣ Import Database (2 minutes)

1. In cPanel → Click **"phpMyAdmin"**
2. Select your database
3. Click **"Import"** tab
4. Upload `database_setup.sql`
5. Click **"Go"** ✓

---

## Your Site is Live! 🎉

Visit: `https://yourname.infinityfreeapp.com`

Login with:
- **Username:** `admin`
- **Password:** `admin123`

---

## Key Database Credentials

When you're asked for database info, use:

```
Host: localhost
Database: if0_XXXXXXX_maize_db (from cPanel)
Username: if0_XXXXXXX_maize_user (from cPanel)
Password: (you set this)
```

Go to cPanel → MySQL Databases to see your exact names!

---

## Helpful Links

- **Infinity Free:** https://www.infinityfree.net
- **cPanel Guide:** https://docs.cpanel.net
- **phpMyAdmin Help:** https://docs.phpmyadmin.net
- **FileZilla:** https://filezilla-project.org

---

**Need detailed help?** Read `DEPLOY_INFINITY_FREE.md` in your project folder!
