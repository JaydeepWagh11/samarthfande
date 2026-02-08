# How to Make Your Website Live - Deployment Guide

This guide will help you deploy your FabElec website from local XAMPP to a live web server.

## Prerequisites

- Your website is working locally on XAMPP
- You have a domain name (or will use a free subdomain)
- You have chosen a web hosting provider

## Step 1: Choose a Web Hosting Provider

### Recommended PHP Hosting Providers:

1. **Shared Hosting (Budget-friendly)**
   - **cPanel Hosting** (Hostinger, Bluehost, SiteGround)
   - **Price**: $3-10/month
   - **Best for**: Small to medium websites

2. **VPS Hosting** (More control)
   - **DigitalOcean, Linode, Vultr**
   - **Price**: $5-20/month
   - **Best for**: More control and scalability

3. **Free Hosting** (For testing)
   - **000webhost, InfinityFree**
   - **Limitations**: Limited features, ads

## Step 2: Prepare Your Files for Upload

### Files to Upload:

✅ **Upload these:**
- All `.php` files (index.php, services.php, about.php, etc.)
- `assets/` folder (CSS, JS, images)
- `includes/` folder (header.php, footer.php)
- `public/` folder (images, favicon)
- `config.php`
- `contact-handler.php`
- `login.php`
- `README.md` (optional)

❌ **Don't upload:**
- `node_modules/` (if any)
- `.git/` folder
- Development files

### Create a Deployment Package:

1. **Create a clean folder** with only necessary files
2. **Or use FTP/SFTP** to upload directly

## Step 3: Update Configuration Files

### Update `config.php`:

Before uploading, update your database credentials:

```php
<?php
// Update these with your hosting provider's database details
define('DB_HOST', 'localhost'); // Usually 'localhost' on shared hosting
define('DB_USER', 'your_database_username'); // Provided by hosting
define('DB_PASS', 'your_database_password'); // Provided by hosting
define('DB_NAME', 'your_database_name'); // Create in hosting control panel
?>
```

### Update File Paths (if needed):

If your site is in a subdirectory, you may need to update paths in:
- `includes/header.php` (logo path)
- `includes/footer.php` (logo path)
- `login.php` (logo path)

## Step 4: Upload Files to Server

### Method 1: Using FTP Client (Recommended)

1. **Download FTP Client:**
   - FileZilla (free): https://filezilla-project.org/
   - WinSCP (Windows): https://winscp.net/

2. **Get FTP Credentials from Hosting:**
   - FTP Host: `ftp.yourdomain.com` or IP address
   - FTP Username: Provided by hosting
   - FTP Password: Provided by hosting
   - Port: Usually 21

3. **Connect and Upload:**
   - Connect to your server
   - Navigate to `public_html/` or `www/` or `htdocs/` folder
   - Upload all your files maintaining the folder structure

### Method 2: Using cPanel File Manager

1. Log into cPanel
2. Open "File Manager"
3. Navigate to `public_html/`
4. Upload files (zip and extract, or upload individually)

### Method 3: Using Git (Advanced)

```bash
# If you have Git repository
git clone your-repo-url
# Or push to server via Git
```

## Step 5: Set Up Database

### Create Database:

1. **In cPanel:**
   - Go to "MySQL Databases"
   - Create new database: `fabelec_db`
   - Create database user
   - Add user to database with ALL PRIVILEGES

2. **Or via phpMyAdmin:**
   - Open phpMyAdmin
   - Create database manually
   - Import SQL (if you exported from local)

### Database Auto-Creation:

Your `config.php` will automatically create tables on first page load, but you can also:

1. **Access your website**: `http://yourdomain.com/index.php`
2. **The database tables will be created automatically**
3. **Or manually run** the SQL from `config.php`

## Step 6: Configure Website Settings

### Update Base Paths (if needed):

If your site is in a subdirectory, update paths in header/footer:

```php
// In includes/header.php and footer.php
$base_path = dirname($_SERVER['PHP_SELF']);
$logo_url = ($base_path == '/' || $base_path == '\\' || $base_path == '.') 
    ? 'public/images/logo.png' 
    : $base_path . '/public/images/logo.png';
```

### Set File Permissions:

Set these permissions via FTP or cPanel:
- Folders: `755`
- PHP files: `644`
- `config.php`: `600` (more secure)

## Step 7: Test Your Live Website

### Checklist:

- [ ] Homepage loads correctly
- [ ] All pages work (services, about, portfolio, etc.)
- [ ] Logo displays correctly
- [ ] Contact form works
- [ ] Database connection works
- [ ] Login page works
- [ ] All images load
- [ ] CSS and JavaScript load
- [ ] Mobile responsive works

### Common Issues & Fixes:

1. **"500 Internal Server Error"**
   - Check file permissions
   - Check PHP version (need PHP 7.4+)
   - Check error logs in cPanel

2. **"Database Connection Failed"**
   - Verify database credentials in `config.php`
   - Check database host (might be `localhost` or specific host)

3. **"Images Not Loading"**
   - Check file paths (use relative paths)
   - Verify file permissions
   - Check if files uploaded correctly

4. **"CSS/JS Not Loading"**
   - Clear browser cache
   - Check file paths in HTML
   - Verify files uploaded to `assets/` folder

## Step 8: Domain Configuration

### If Using Your Own Domain:

1. **Point Domain to Hosting:**
   - Update DNS records at your domain registrar
   - Set A record to hosting IP
   - Or use hosting's nameservers

2. **Wait for DNS Propagation:**
   - Usually 24-48 hours
   - Can check with: https://www.whatsmydns.net/

### If Using Free Subdomain:

- Most hosting providers give free subdomain
- Example: `yourname.hostingprovider.com`

## Step 9: SSL Certificate (HTTPS)

### Enable SSL:

1. **Free SSL (Let's Encrypt):**
   - Most hosting providers offer free SSL
   - Enable in cPanel → SSL/TLS
   - Or use "Let's Encrypt" option

2. **Force HTTPS:**
   Add to `.htaccess` file:
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

## Step 10: Security Checklist

### Before Going Live:

- [ ] Change default database passwords
- [ ] Set proper file permissions
- [ ] Remove or protect `config.php` from direct access
- [ ] Enable SSL/HTTPS
- [ ] Update contact form to prevent spam
- [ ] Regular backups enabled
- [ ] Strong passwords for admin/login

### Create `.htaccess` for Security:

Create `.htaccess` in root directory:

```apache
# Protect config file
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>

# Prevent directory listing
Options -Indexes

# Enable error pages (optional)
ErrorDocument 404 /404.php
```

## Step 11: Performance Optimization

### Enable Caching:

Add to `.htaccess`:
```apache
# Browser Caching
<IfModule mod_expires.c>
ExpiresActive On
ExpiresByType image/jpg "access plus 1 year"
ExpiresByType image/jpeg "access plus 1 year"
ExpiresByType image/png "access plus 1 year"
ExpiresByType text/css "access plus 1 month"
ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### Compress Files:

```apache
# Gzip Compression
<IfModule mod_deflate.c>
AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

## Quick Deployment Checklist

- [ ] Choose hosting provider
- [ ] Update `config.php` with database credentials
- [ ] Upload all files via FTP/cPanel
- [ ] Create database in hosting control panel
- [ ] Test website functionality
- [ ] Configure domain/DNS
- [ ] Enable SSL certificate
- [ ] Set up security (.htaccess)
- [ ] Test contact form
- [ ] Test on mobile devices
- [ ] Set up regular backups

## Recommended Hosting Providers

### Budget-Friendly:
- **Hostinger** - $2.99/month (good for beginners)
- **Bluehost** - $3.95/month (popular, reliable)
- **SiteGround** - $3.99/month (excellent support)

### Free Options (Testing):
- **000webhost** - Free with limitations
- **InfinityFree** - Free PHP hosting

## Support

If you encounter issues:
1. Check hosting provider's documentation
2. Contact hosting support
3. Check PHP error logs in cPanel
4. Verify all file paths are correct

## Post-Deployment

After going live:
- Monitor website performance
- Set up Google Analytics
- Submit sitemap to Google Search Console
- Regular backups
- Keep PHP and dependencies updated

---

**Your website will be live at:** `http://yourdomain.com` or `https://yourdomain.com`

Good luck with your deployment! 🚀
