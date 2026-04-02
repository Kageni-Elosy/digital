# Quick Deployment Steps

## Option 1: Deploy to Railway (Recommended ⭐)

**Best choice for PHP + MySQL projects**

```bash
# 1. Install Railway CLI
npm install -g railway

# 2. Login to Railway
railway login

# 3. Initialize project
railway init

# 4. Add MySQL service
railway add -d mysql

# 5. Deploy
railway up

# 6. Get your URL
railway domains
```

**That's it!** Railway auto-detects PHP and sets up everything.

---

## Option 2: Deploy to Vercel

```bash
# 1. Vercel CLI (optional)
npm install -g vercel

# 2. Push to GitHub
git push origin main

# 3. Go to vercel.com/dashboard
# - Click "New Project"
# - Import your GitHub repo
# - Set Environment Variables:
#   DB_HOST=your-db-host
#   DB_DATABASE=your-db-name
#   DB_USERNAME=your-user
#   DB_PASSWORD=your-password

# 4. Click Deploy
```

---

## Option 3: Traditional Hosting (Easiest)

Use Bluehost, Hostinger, or SiteGround:
1. Upload files via FTP/SFTP
2. Create MySQL database in cPanel
3. Update `config.php` with credentials
4. Import `database_setup.sql`
5. Visit your domain!

---

## Environment Variables Needed

```
DB_HOST=database.example.com
DB_DATABASE=maize_db
DB_USERNAME=db_user
DB_PASSWORD=secure_password
```

---

## Testing Before Deployment

```bash
# Start local server
php -S localhost:8000

# Visit
http://localhost:8000

# Test login with:
# Username: admin
# Password: admin123
```

---

## Need Help?

- **Railway:** https://railway.app/docs
- **Vercel PHP:** https://vercel.com/docs/functions/serverless-functions/runtimes/php
- **Traditional Hosting:** Contact your provider's support
