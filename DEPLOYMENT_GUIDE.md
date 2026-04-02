# Deployment Guide - Digital Maize System

## ⚠️ Important: Vercel Limitations

**Vercel has limited PHP support.** For a database-driven PHP application, consider these alternatives:

✅ **Recommended for this project:**
- **Railway.app** - Best for PHP + MySQL
- **Render.com** - Great for full-stack apps
- **Heroku** - Traditional PHP hosting
- **Traditional PHP Hosting** - Bluehost, Hostinger, SiteGround

## Deploying to Vercel (Limited Support)

### Prerequisites:
1. **Vercel Account** - Sign up at [vercel.com](https://vercel.com)
2. **GitHub Account** - Push your code to GitHub
3. **MySQL Database** - Use AWS RDS, PlanetScale, or similar hosted database

### Step 1: Prepare Your Project

```bash
# Make sure you have these files in your root directory:
- vercel.json (already created)
- .env.example (already created)
- config.php (updated with env vars)
```

### Step 2: Push to GitHub

```bash
git init
git add .
git commit -m "Initial commit - Digital Maize System"
git branch -M main
git remote add origin https://github.com/yourusername/maize-record-system.git
git push -u origin main
```

### Step 3: Connect to Vercel

1. Go to [vercel.com/dashboard](https://vercel.com/dashboard)
2. Click "New Project"
3. Select "Import Git Repository"
4. Choose your GitHub repo
5. Click "Import"

### Step 4: Set Environment Variables

1. In Vercel Dashboard → Your Project → Settings → Environment Variables
2. Add these variables:

```
DB_HOST=your-database-host.mysql.com
DB_DATABASE=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### Step 5: Deploy

Click "Deploy" - Vercel will automatically deploy when you push to GitHub.

---

## ⭐ BETTER OPTION: Deploy to Railway.app

### Railway is Much Better for PHP + MySQL!

#### Step 1: Sign Up
Go to [railway.app](https://railway.app) and sign up with GitHub

#### Step 2: Push Code to GitHub
```bash
git push origin main
```

#### Step 3: Create Railway Project
1. Click "New Project"
2. Select "Deploy from GitHub repo"
3. Choose your repository
4. Railway auto-detects PHP → Deploys automatically!

#### Step 4: Add MySQL Database
1. In Railway Dashboard → Create new service
2. Select "MySQL"
3. Railway will auto-configure connection variables

#### Step 5: Set Environment Variables
Railway automatically creates variables for:
- `DATABASE_URL`
- `DB_HOST`
- `DB_PORT`
- `DB_USER`
- `DB_PASSWORD`

Reference them in your `config.php` (already configured)

---

## Project Structure for Deployment

```
maize-record-system/
├── index.php              ✅ Login page
├── config.php             ✅ Database (uses env vars)
├── dashboard.php          ✅ Main dashboard
├── add_farmer.php         ✅ Add farmer form
├── add_delivery.php       ✅ Add delivery form
├── delivery_history.php   ✅ History page
├── reports.php            ✅ Reports page
├── logout.php             ✅ Logout handler
├── style.css              ✅ Styles
├── script.js              ✅ JavaScript
├── database_setup.sql     ✅ Database schema
├── vercel.json            ✅ Vercel config (NEW)
├── .env.example           ✅ Environment template (NEW)
└── .gitignore             ✅ Git ignore file

```

### Create .gitignore

```bash
.env
.env.local
*.log
.DS_Store
node_modules/
```

---

## Database Setup

### 1. Create Database Remotely

**Using PlanetScale (MySQL Compatible):**
1. Go to [planetscale.com](https://planetscale.com)
2. Create free account
3. Create new database
4. Get connection string

**Using AWS RDS:**
1. Create MySQL instance
2. Copy endpoint, username, password

### 2. Import Schema

```bash
# Connect to your remote database
mysql -h your-host -u your-user -p your-database < database_setup.sql
```

### 3. Add Demo Users

```sql
INSERT INTO users (username, email, password, full_name, phone_number, role, created_at) 
VALUES 
('admin', 'admin@example.com', 'admin123', 'Administrator', '07XXXXXXXX', 'admin', NOW()),
('user', 'user@example.com', 'user123', 'Regular User', '07XXXXXXXX', 'user', NOW()),
('manager', 'manager@example.com', 'manager123', 'Manager', '07XXXXXXXX', 'user', NOW());
```

---

## Testing Your Deployment

### Local Testing First:
```bash
php -S localhost:8000
# Visit http://localhost:8000
```

### After Deployment:
1. Visit your Vercel/Railway URL
2. Test login with demo credentials
3. Test adding a farmer
4. Test recording delivery
5. Test reports page

---

## Troubleshooting

### "Database Connection Failed"
- Check environment variables are set correctly
- Verify database host is accessible
- Check username/password

### "PDOException"
- Ensure database exists
- Run `database_setup.sql` to create tables
- Check charset is utf8mb4

### "Headers already sent"
- Ensure no spaces before `<?php`
- Check for BOM in config.php

---

## Security Recommendations

**Before Going Live:**

1. ✅ Hash passwords in database:
```sql
UPDATE users SET password = MD5(password) WHERE 1=1;
```

2. ✅ Use strong session security in config:
```php
session_set_cookie_params(['secure' => true, 'httponly' => true]);
```

3. ✅ Enable HTTPS (all platforms do this automatically)

4. ✅ Set proper file permissions:
```bash
chmod 600 config.php
chmod 755 *.php
```

---

## Summary

**Recommended Path:**
1. ✅ Push to GitHub
2. ✅ Deploy to Railway.app (best for PHP + MySQL)
3. ✅ Set up MySQL database
4. ✅ Test thoroughly
5. ✅ Go live!

**If using Vercel:**
1. ✅ Push to GitHub
2. ✅ Deploy to Vercel
3. ✅ Use external MySQL (PlanetScale, AWS RDS)
4. ✅ Set env variables
5. ✅ Test thoroughly

**Questions?** Check Railway.app or Vercel docs for more details.
