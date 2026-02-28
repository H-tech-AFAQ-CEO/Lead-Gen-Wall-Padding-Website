# Hostinger Deployment Guide

## 🚀 Quick Deployment Steps

### 1. Upload Files to Hostinger
- Upload all files from the `Lead-Gen Wall Padding Website` folder to your Hostinger public_html directory
- **DO NOT** upload any `.env.example` files or local development files

### 2. Configure Database on Hostinger
1. Log in to Hostinger Control Panel
2. Go to **MySQL Database** under **Database**
3. Create a new database:
   - Database name: `balco`
   - Username: `balco_user` (or similar)
   - Password: Generate a strong password
4. Note down the database credentials

### 3. Update .env File
Edit the `.env` file on Hostinger with your actual database credentials:

```env
# Database Configuration - Update these for Hostinger
DB_HOST=localhost
DB_NAME=balco
DB_USER=your_hostinger_db_user
DB_PASSWORD=your_hostinger_db_password

# Admin Credentials - CHANGE THESE FOR PRODUCTION
ADMIN_USERNAME=admin
ADMIN_PASSWORD=change_this_password_now
ADMIN_EMAIL=admin@balco-global.co.uk
ADMIN_FULL_NAME=Super Admin

# Security - CHANGE THESE FOR PRODUCTION
SESSION_SECRET=change_this_secret_key_in_production_123456
HASH_SALT=change_this_salt_in_production_789012

# Email Configuration - Update for Hostinger
SMTP_HOST=localhost
SMTP_PORT=587
SMTP_USERNAME=your_hostinger_email
SMTP_PASSWORD=your_hostinger_email_password
SMTP_FROM_EMAIL=info@balco-global.co.uk
SMTP_FROM_NAME=Balco Wall Padding

# Website Configuration - Update for Hostinger
SITE_URL=https://yourdomain.com/
UPLOAD_PATH=uploads/
MAX_FILE_SIZE=5242880

# Debug Mode - SET TO FALSE IN PRODUCTION
DEBUG=false
```

### 4. Run Production Setup
1. Visit: `https://yourdomain.com/setup_production.php`
2. Follow the setup instructions
3. **IMPORTANT**: Delete `setup_production.php` after setup is complete

### 5. Login to Admin Panel
- Go to: `https://yourdomain.com/admin/login.php`
- Use the credentials you set in `.env` file
- Configure your website settings

## 📋 Pre-Deployment Checklist

### ✅ Security
- [ ] Change default admin password in `.env`
- [ ] Update database credentials in `.env`
- [ ] Change SESSION_SECRET and HASH_SALT
- [ ] Set `DEBUG=false` in `.env`
- [ ] Delete setup script after use
- [ ] Ensure `.env` file is not accessible via web

### ✅ Database
- [ ] Create database on Hostinger
- [ ] Import database structure (or run setup script)
- [ ] Test database connection
- [ ] Create admin user

### ✅ Files
- [ ] Upload all PHP files
- [ ] Upload `.env` file
- [ ] Upload `.htaccess` file
- [ ] Create uploads directory with proper permissions
- [ ] Test file uploads

### ✅ Configuration
- [ ] Update SITE_URL in `.env`
- [ ] Configure email settings
- [ ] Test contact form
- [ ] Test admin login

## 🔧 File Structure for Hostinger

```
public_html/
├── .env                        # Environment configuration
├── .htaccess                   # Security and server rules
├── admin/
│   ├── index.php              # Admin dashboard
│   ├── login.php              # Admin login
│   ├── auth.php               # Authentication
│   ├── settings.php           # Website settings
│   ├── gallery.php            # Gallery management
│   ├── upload_handler.php      # Image upload
│   └── [other admin files...]
├── config/
│   ├── database.php           # Database connection
│   └── env.php                # Environment loader
├── uploads/                   # Image uploads (create this)
├── index.php                  # Dynamic homepage
├── contact_handler.php        # Contact form
├── database.sql               # Database structure (optional)
└── README.md                  # Documentation
```

## 🛠️ Common Hostinger Issues

### 1. Database Connection Issues
- **Problem**: "Access denied for user"
- **Solution**: Check database credentials in `.env`
- **Solution**: Ensure database user has permissions

### 2. File Permission Issues
- **Problem**: Can't upload images
- **Solution**: Set uploads directory to 755 permissions
- **Solution**: Ensure PHP has write permissions

### 3. Email Issues
- **Problem**: Contact form not sending emails
- **Solution**: Configure SMTP settings in `.env`
- **Solution**: Use Hostinger's SMTP settings

### 4. .env File Access
- **Problem**: .env file accessible via browser
- **Solution**: Ensure `.htaccess` is blocking access
- **Solution**: Check file permissions

## 📧 Hostinger SMTP Configuration

For email functionality, update your `.env` with Hostinger SMTP:

```env
SMTP_HOST=smtp.hostinger.com
SMTP_PORT=587
SMTP_USERNAME=your_email@yourdomain.com
SMTP_PASSWORD=your_email_password
SMTP_FROM_EMAIL=info@yourdomain.com
SMTP_FROM_NAME=Balco Wall Padding
```

## 🔒 Security Best Practices

1. **Strong Passwords**: Use strong admin password
2. **Database Security**: Limit database user permissions
3. **File Protection**: Ensure sensitive files are not web-accessible
4. **Regular Backups**: Backup database and files regularly
5. **HTTPS**: Ensure SSL certificate is installed
6. **Updates**: Keep PHP and MySQL updated

## 🚀 Post-Deployment

1. **Test Everything**: Login, upload images, submit contact form
2. **Monitor Logs**: Check error logs for issues
3. **Performance**: Test website speed
4. **SEO**: Verify meta tags and structured data
5. **Mobile**: Test on mobile devices

## 🆘 Support

If you encounter issues:
1. Check Hostinger error logs
2. Verify database credentials
3. Test file permissions
4. Check PHP version (requires PHP 7.4+)
5. Contact Hostinger support if needed

---

**Note**: Always backup your website before making changes in production!
