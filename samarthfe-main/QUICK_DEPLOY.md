# Quick Deployment Steps

## Fastest Way to Go Live

### 1. Choose Hosting (5 minutes)
- Sign up at **Hostinger** or **Bluehost** ($3-5/month)
- Get your hosting account details

### 2. Prepare Files (10 minutes)
- Zip your project folder (excluding node_modules, .git)
- Files needed: All PHP files, assets/, includes/, public/, config.php

### 3. Upload Files (15 minutes)
- Log into cPanel
- Use File Manager → Upload → Extract zip
- OR use FileZilla FTP client

### 4. Create Database (5 minutes)
- cPanel → MySQL Databases
- Create database: `fabelec_db`
- Create user and assign to database
- Note the credentials

### 5. Update Config (2 minutes)
- Edit `config.php` on server
- Update database credentials:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'your_db_user');
  define('DB_PASS', 'your_db_pass');
  define('DB_NAME', 'fabelec_db');
  ```

### 6. Test (5 minutes)
- Visit: `http://yourdomain.com`
- Test all pages
- Test contact form
- Check logo displays

### 7. Enable SSL (5 minutes)
- cPanel → SSL/TLS
- Install Let's Encrypt (free)
- Force HTTPS in .htaccess

**Total Time: ~45 minutes**

## Essential Files Checklist

```
✅ index.php
✅ services.php
✅ about.php
✅ portfolio.php
✅ partners.php
✅ contact.php
✅ contact-handler.php
✅ login.php
✅ config.php
✅ .htaccess
✅ 404.php
✅ assets/css/style.css
✅ assets/js/main.js
✅ includes/header.php
✅ includes/footer.php
✅ public/images/logo.png
✅ public/favicon.ico
```

## Common Hosting Providers

| Provider | Price | Best For |
|----------|-------|----------|
| Hostinger | $2.99/mo | Beginners |
| Bluehost | $3.95/mo | WordPress + PHP |
| SiteGround | $3.99/mo | Performance |
| DigitalOcean | $5/mo | VPS (Advanced) |

## Need Help?

1. **Hosting Support** - Contact your provider
2. **Check Error Logs** - cPanel → Error Log
3. **Test Locally First** - Make sure everything works on XAMPP
4. **File Permissions** - Set folders to 755, files to 644

---

**Your site will be live at:** `https://yourdomain.com` 🎉
