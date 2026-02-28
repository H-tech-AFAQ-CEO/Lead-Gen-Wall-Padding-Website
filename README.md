# Balco Wall Padding - Dynamic Website with Admin Portal

A complete PHP-based dynamic website for Balco Wall Padding with full admin management system.

## Features

### Frontend
- **Responsive Design**: Mobile-first approach with desktop, tablet, and mobile layouts
- **Dynamic Content**: All content managed through database
- **SEO Optimized**: Meta tags, structured data, and performance optimizations
- **Modern UI**: Clean, professional design with smooth animations
- **Contact Form**: Functional contact form with email notifications

### Admin Portal
- **Secure Authentication**: Role-based admin access with .env configuration
- **Dashboard**: Overview with statistics and recent activity
- **Content Management**: Full control over all website content
- **Image Upload**: Drag-and-drop image management
- **Settings Management**: Configure website settings and SEO
- **Database Driven**: MySQL backend for all content

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP (for local development)

### Step 1: Environment Configuration

1. Copy and configure the `.env` file:
   ```bash
   cp .env.example .env
   ```

2. Update the `.env` file with your settings:
   ```env
   # Database Configuration
   DB_HOST=localhost
   DB_NAME=balco
   DB_USER=root
   DB_PASSWORD=your_mysql_password

   # Admin Credentials
   ADMIN_USERNAME=admin
   ADMIN_PASSWORD=your_secure_password
   ADMIN_EMAIL=admin@balco-global.co.uk
   ADMIN_FULL_NAME=Super Admin
   ```

### Step 2: Database Setup

1. Create a new database in MySQL:
   ```sql
   CREATE DATABASE balco;
   ```

2. Import the database structure:
   ```bash
   mysql -u root -p balco < database.sql
   ```

3. Run the admin setup script:
   ```bash
   php setup_admin.php
   ```

### Step 3: File Permissions

Set appropriate permissions for uploads directory:
```bash
chmod 755 uploads/
chmod 755 uploads/gallery/
chmod 755 uploads/projects/
chmod 755 uploads/products/
chmod 755 uploads/testimonials/
chmod 755 uploads/logos/
```

### Step 4: Access the Website

1. **Frontend**: `http://localhost/Lead-Gen%20Wall%20Padding%20Website/`
2. **Admin Portal**: `http://localhost/Lead-Gen%20Wall%20Padding%20Website/admin/`

### Default Admin Login
- **Username**: Set in `.env` file (default: `admin`)
- **Password**: Set in `.env` file (default: `admin123`)

## Security Features

### Environment Configuration
- **.env Protection**: .htaccess rules prevent access to .env file
- **Config Protection**: All configuration files are protected
- **Secure Headers**: Security headers enabled for XSS and clickjacking protection

### Authentication Security
- **Password Hashing**: Uses PHP's password_hash() with bcrypt
- **SQL Injection Prevention**: Prepared statements throughout
- **XSS Protection**: Input sanitization and output encoding
- **Session Security**: Secure session management
- **File Upload Security**: File type and size validation

## File Structure

```
Lead-Gen Wall Padding Website/
├── .env                        # Environment configuration (PROTECTED)
├── .htaccess                   # Security and server configuration
├── admin/
│   ├── index.php              # Admin dashboard
│   ├── login.php              # Admin login
│   ├── auth.php               # Authentication system
│   ├── settings.php           # Website settings
│   ├── gallery.php            # Gallery management
│   ├── projects.php           # Projects management
│   ├── products.php           # Products management
│   ├── testimonials.php        # Testimonials management
│   ├── faqs.php               # FAQs management
│   ├── contacts.php           # Contact messages
│   ├── users.php              # User management
│   └── upload_handler.php      # Image upload handler
├── config/
│   ├── database.php           # Database configuration
│   └── env.php                # Environment loader
├── uploads/                   # Image uploads (auto-created)
├── index.php                  # Dynamic homepage
├── contact_handler.php        # Contact form processor
├── setup_admin.php            # Admin setup script
├── database.sql               # Database structure
└── README.md                  # This file
```

## Environment Variables

The `.env` file contains all configuration options:

### Database Configuration
- `DB_HOST`: Database server hostname
- `DB_NAME`: Database name
- `DB_USER`: Database username
- `DB_PASSWORD`: Database password

### Admin Credentials
- `ADMIN_USERNAME`: Admin login username
- `ADMIN_PASSWORD`: Admin login password
- `ADMIN_EMAIL`: Admin email address
- `ADMIN_FULL_NAME`: Admin display name

### Security Settings
- `SESSION_SECRET`: Session encryption key
- `HASH_SALT`: Password hashing salt

### Email Configuration
- `SMTP_HOST`: SMTP server hostname
- `SMTP_PORT`: SMTP server port
- `SMTP_USERNAME`: SMTP username
- `SMTP_PASSWORD`: SMTP password

### Website Configuration
- `SITE_URL`: Base URL of the website
- `UPLOAD_PATH`: Directory for file uploads
- `MAX_FILE_SIZE`: Maximum file upload size

## Admin Portal Features

### Dashboard
- Real-time statistics
- Recent contact submissions
- Quick access to all management sections

### Website Settings
- **General**: Site title, description, company info
- **Contact**: Email, phone, address management
- **SEO**: Meta keywords, Google Analytics
- **Appearance**: Logo upload, hero section content

### Content Management
- **Gallery**: Image management with categories
- **Projects**: Portfolio management
- **Products**: Product catalog management
- **Testimonials**: Customer reviews management
- **FAQs**: Frequently asked questions management

### Contact Management
- View all contact submissions
- Mark messages as read/responded
- Email notifications for new submissions

### User Management
- Multiple admin users
- Role-based permissions (Super Admin, Admin, Editor)
- User activity tracking

## Database Tables

- `admin_users` - Admin user accounts
- `website_settings` - Website configuration
- `gallery_images` - Gallery images
- `projects` - Portfolio projects
- `products` - Product catalog
- `testimonials` - Customer testimonials
- `faqs` - Frequently asked questions
- `contact_submissions` - Contact form submissions

## Customization

### Adding New Content Types

1. Create database table in `database.sql`
2. Add management page in `admin/` directory
3. Update navigation in admin sidebar
4. Add frontend display logic

### Styling

- CSS is embedded in PHP files for easy customization
- Uses CSS variables for consistent theming
- Responsive design with mobile-first approach

### Email Templates

- Email templates in `contact_handler.php`
- Auto-reply functionality
- HTML email support

## Performance Features

- **Image Optimization**: Lazy loading and proper sizing
- **Caching**: Browser caching headers
- **Minified Assets**: Optimized CSS and JavaScript
- **SEO Optimized**: Meta tags, structured data, sitemap ready

## Security Checklist

### Production Deployment
- [ ] Change default admin password in `.env`
- [ ] Set strong database password
- [ ] Enable HTTPS with SSL certificate
- [ ] Set proper file permissions
- [ ] Disable error display in production
- [ ] Set up regular backups
- [ ] Configure firewall rules
- [ ] Monitor access logs

### File Security
- [ ] Ensure `.env` is not web-accessible
- [ ] Protect config directories
- [ ] Validate all file uploads
- [ ] Use secure file permissions

## Support

For issues or questions:
1. Check error logs in XAMPP
2. Verify database connection
3. Ensure file permissions are correct
4. Test with admin credentials from `.env`
5. Run `php setup_admin.php` if login issues persist

## License

This project is proprietary to Balco Wall Padding.

---

**Note**: This is a complete production-ready system. Ensure proper security measures in production environment including HTTPS, regular backups, and security updates.
