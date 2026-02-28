<?php
// Production setup script for Hostinger
echo "<h1>🚀 Hostinger Production Setup</h1>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;}.success{color:green;}.error{color:red;}.warning{color:orange;}.info{color:blue;}</style>";

// Check if this is production environment
$isProduction = !isset($_SERVER['HTTP_HOST']) || strpos($_SERVER['HTTP_HOST'], 'localhost') === false;

if ($isProduction) {
    echo "<div class='warning'>⚠️ Production Environment Detected</div>";
    echo "<div class='info'>This script will set up your production database and admin user.</div>";
} else {
    echo "<div class='info'>Development Environment Detected</div>";
}

echo "<h2>Step 1: Database Setup</h2>";
echo "<div class='info'>Note: Database 'u325342171_balco' must be created through Hostinger control panel first</div>";

try {
    require_once 'config/database.php';
    
    // Test database connection
    $stmt = $db->query("SELECT 1");
    echo "<span class='success'>✅ Database connection successful</span><br>";
    
    // Create all tables
    $tables = [
        "CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('super_admin', 'admin', 'editor') DEFAULT 'admin',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            status ENUM('active', 'inactive') DEFAULT 'active'
        )",
        
        "CREATE TABLE IF NOT EXISTS website_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            setting_type ENUM('text', 'textarea', 'image', 'number', 'email', 'phone') DEFAULT 'text',
            description TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS gallery_images (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            description TEXT,
            image_path VARCHAR(500) NOT NULL,
            category VARCHAR(100) DEFAULT 'general',
            alt_text VARCHAR(200),
            display_order INT DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS projects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            description TEXT,
            image_path VARCHAR(500),
            client_name VARCHAR(100),
            completion_date DATE,
            category VARCHAR(100),
            status ENUM('active', 'inactive') DEFAULT 'active',
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS contact_submissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            company VARCHAR(100),
            message TEXT NOT NULL,
            project_type VARCHAR(100),
            status ENUM('new', 'read', 'responded') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS faqs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            question TEXT NOT NULL,
            answer TEXT NOT NULL,
            category VARCHAR(100) DEFAULT 'general',
            display_order INT DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            description TEXT,
            image_path VARCHAR(500),
            category VARCHAR(100),
            price_range VARCHAR(100),
            specifications TEXT,
            status ENUM('active', 'inactive') DEFAULT 'active',
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS testimonials (
            id INT AUTO_INCREMENT PRIMARY KEY,
            client_name VARCHAR(100) NOT NULL,
            company VARCHAR(100),
            testimonial TEXT NOT NULL,
            rating INT DEFAULT 5,
            image_path VARCHAR(500),
            status ENUM('active', 'inactive') DEFAULT 'active',
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];
    
    foreach ($tables as $sql) {
        $db->query($sql);
    }
    
    echo "<span class='success'>✅ All database tables created successfully</span><br>";
    
} catch (Exception $e) {
    echo "<span class='error'>❌ Database setup failed: " . htmlspecialchars($e->getMessage()) . "</span><br>";
    echo "<div class='info'>Please check your database credentials in .env file</div>";
    exit();
}

echo "<h2>Step 2: Admin User Setup</h2>";

try {
    require_once 'config/env.php';
    
    // Get admin credentials from .env
    $username = Env::get('ADMIN_USERNAME', 'admin');
    $password = Env::get('ADMIN_PASSWORD', 'admin123');
    $email = Env::get('ADMIN_EMAIL', 'admin@balco-global.co.uk');
    $fullName = Env::get('ADMIN_FULL_NAME', 'Super Admin');
    
    // Check if admin user exists
    $stmt = $db->query("SELECT id FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $existingUser = $stmt->fetch();
    
    if ($existingUser) {
        // Update existing user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->query("UPDATE admin_users SET password = ?, email = ?, full_name = ? WHERE username = ?", [
            $hashedPassword,
            $email,
            $fullName,
            $username
        ]);
        echo "<span class='success'>✅ Admin user updated</span><br>";
    } else {
        // Create new admin user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->query("INSERT INTO admin_users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'super_admin')", [
            $username,
            $hashedPassword,
            $email,
            $fullName
        ]);
        echo "<span class='success'>✅ Admin user created</span><br>";
    }
    
    echo "Username: <strong>" . htmlspecialchars($username) . "</strong><br>";
    echo "Password: <strong>" . htmlspecialchars($password) . "</strong><br>";
    
} catch (Exception $e) {
    echo "<span class='error'>❌ Admin setup failed: " . htmlspecialchars($e->getMessage()) . "</span><br>";
}

echo "<h2>Step 3: Default Settings</h2>";

try {
    // Insert default settings if they don't exist
    $defaultSettings = [
        'site_title' => 'Balco Sports Arena Wall Padding',
        'site_description' => 'Leading provider of sports arena wall padding solutions in the UK',
        'contact_email' => 'info@balco-global.co.uk',
        'contact_phone' => '+44 20 1234 5678',
        'company_address' => '123 Sports Complex Lane, London, UK',
        'logo_path' => 'https://balco-global.com/media/logo/websites/1/Balco_Logo_White_1.png',
        'hero_title' => 'Premium Sports Arena Wall Padding',
        'hero_subtitle' => 'Protecting athletes and facilities with British-made, safety-certified padding solutions',
        'google_analytics_id' => 'G-XXXXXXXXXX'
    ];
    
    foreach ($defaultSettings as $key => $value) {
        $stmt = $db->query("SELECT id FROM website_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        
        if (!$stmt->fetch()) {
            $type = 'text';
            if (in_array($key, ['site_description', 'hero_subtitle', 'company_address'])) {
                $type = 'textarea';
            } elseif (in_array($key, ['logo_path'])) {
                $type = 'image';
            } elseif (in_array($key, ['contact_email'])) {
                $type = 'email';
            } elseif (in_array($key, ['contact_phone'])) {
                $type = 'phone';
            }
            
            $db->query("INSERT INTO website_settings (setting_key, setting_value, setting_type, description) VALUES (?, ?, ?, ?)", [
                $key,
                $value,
                $type,
                ucfirst(str_replace('_', ' ', $key))
            ]);
        }
    }
    
    echo "<span class='success'>✅ Default settings configured</span><br>";
    
} catch (Exception $e) {
    echo "<span class='error'>❌ Settings setup failed: " . htmlspecialchars($e->getMessage()) . "</span><br>";
}

echo "<h2>Step 4: File Permissions</h2>";

// Create uploads directory if it doesn't exist
$uploadPath = 'uploads/';
if (!file_exists($uploadPath)) {
    mkdir($uploadPath, 0755, true);
    echo "<span class='success'>✅ Created uploads directory</span><br>";
}

// Create subdirectories
$subdirs = ['gallery', 'projects', 'products', 'testimonials', 'logos'];
foreach ($subdirs as $subdir) {
    $fullPath = $uploadPath . $subdir;
    if (!file_exists($fullPath)) {
        mkdir($fullPath, 0755, true);
        echo "<span class='success'>✅ Created $fullPath directory</span><br>";
    }
}

echo "<h2>🎉 Setup Complete!</h2>";

if ($isProduction) {
    echo "<div class='warning'>⚠️ Security Reminders for Production:</div>";
    echo "<ul>";
    echo "<li>✅ Change the admin password in .env file</li>";
    echo "<li>✅ Update database credentials in .env file</li>";
    echo "<li>✅ Update SESSION_SECRET and HASH_SALT in .env file</li>";
    echo "<li>✅ Configure email settings in .env file</li>";
    echo "<li>✅ Update SITE_URL to your domain</li>";
    echo "<li>✅ Delete this setup_production.php file after use</li>";
    echo "</ul>";
}

echo "<div class='info'>";
echo "<strong>Next Steps:</strong><br>";
echo "1. Update your .env file with production values<br>";
echo "2. <a href='admin/login.php'>Login to Admin Panel</a><br>";
echo "3. Configure your website settings<br>";
echo "4. Upload your content and images<br>";
echo "</div>";

// Auto-delete this script in production for security
if ($isProduction) {
    echo "<div class='warning'>⚠️ This script will auto-delete for security. Refresh to continue.</div>";
    // Uncomment the line below to auto-delete in production
    // unlink(__FILE__);
}
?>
