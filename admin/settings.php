<?php
require_once 'auth.php';
$auth->requireLogin();

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'action') {
            // Check if setting exists
            $stmt = $db->query("SELECT id FROM website_settings WHERE setting_key = ?", [$key]);
            if ($stmt->fetch()) {
                // Update existing setting
                $db->query("UPDATE website_settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?", [$value, $key]);
            } else {
                // Insert new setting
                $db->query("INSERT INTO website_settings (setting_key, setting_value) VALUES (?, ?)", [$key, $value]);
            }
        }
    }
    $success = "Settings updated successfully!";
}

// Get all settings
$settings = [];
$stmt = $db->query("SELECT * FROM website_settings ORDER BY setting_key");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Settings - Admin Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
        }
        
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h2 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        
        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .menu-item {
            display: block;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover, .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: #f97316;
        }
        
        .menu-item i {
            margin-right: 0.75rem;
            width: 16px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 2rem;
        }
        
        .page-header {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-header h1 {
            color: #1e293b;
            font-size: 1.5rem;
        }
        
        .btn {
            background: #f97316;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        
        .btn:hover {
            background: #ea580c;
        }
        
        /* Settings Form */
        .settings-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .settings-tabs {
            display: flex;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .tab-btn {
            background: none;
            border: none;
            padding: 1rem 1.5rem;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            color: #64748b;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .tab-btn.active {
            color: #1e293b;
            border-bottom-color: #f97316;
            background: white;
        }
        
        .tab-content {
            display: none;
            padding: 2rem;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h3 {
            color: #1e293b;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #1e293b;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #f97316;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-help {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 0.25rem;
        }
        
        .image-upload-group {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .image-upload-group input[type="file"] {
            flex: 1;
        }
        
        .image-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        
        .success-message {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #16a34a;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .form-actions {
            padding: 1.5rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        
        .btn-secondary {
            background: #64748b;
        }
        
        .btn-secondary:hover {
            background: #475569;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Balco Admin</h2>
                <p>Wall Padding Management</p>
            </div>
            
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="settings.php" class="menu-item active">
                    <i class="fas fa-cog"></i> Website Settings
                </a>
                <a href="gallery.php" class="menu-item">
                    <i class="fas fa-images"></i> Gallery
                </a>
                <a href="projects.php" class="menu-item">
                    <i class="fas fa-project-diagram"></i> Projects
                </a>
                <a href="products.php" class="menu-item">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="testimonials.php" class="menu-item">
                    <i class="fas fa-quote-left"></i> Testimonials
                </a>
                <a href="faqs.php" class="menu-item">
                    <i class="fas fa-question-circle"></i> FAQs
                </a>
                <a href="contacts.php" class="menu-item">
                    <i class="fas fa-envelope"></i> Contact Messages
                </a>
                <a href="users.php" class="menu-item">
                    <i class="fas fa-users"></i> Admin Users
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Website Settings</h1>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Settings Container -->
            <div class="settings-container">
                <form method="POST">
                    <input type="hidden" name="action" value="update">
                    
                    <!-- Settings Tabs -->
                    <div class="settings-tabs">
                        <button type="button" class="tab-btn active" onclick="showTab('general')">General</button>
                        <button type="button" class="tab-btn" onclick="showTab('contact')">Contact</button>
                        <button type="button" class="tab-btn" onclick="showTab('seo')">SEO</button>
                        <button type="button" class="tab-btn" onclick="showTab('appearance')">Appearance</button>
                    </div>
                    
                    <!-- General Settings -->
                    <div id="general" class="tab-content active">
                        <div class="form-section">
                            <h3>Basic Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="site_title">Website Title</label>
                                    <input type="text" name="site_title" id="site_title" value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>">
                                    <div class="form-help">The main title of your website</div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="company_name">Company Name</label>
                                    <input type="text" name="company_name" id="company_name" value="<?php echo htmlspecialchars($settings['company_name'] ?? ''); ?>">
                                    <div class="form-help">Your company name</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="site_description">Website Description</label>
                                <textarea name="site_description" id="site_description"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                                <div class="form-help">Brief description of your website (used for SEO)</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Settings -->
                    <div id="contact" class="tab-content">
                        <div class="form-section">
                            <h3>Contact Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contact_email">Contact Email</label>
                                    <input type="email" name="contact_email" id="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                                    <div class="form-help">Main contact email address</div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact_phone">Contact Phone</label>
                                    <input type="tel" name="contact_phone" id="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                                    <div class="form-help">Main contact phone number</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="company_address">Company Address</label>
                                <textarea name="company_address" id="company_address"><?php echo htmlspecialchars($settings['company_address'] ?? ''); ?></textarea>
                                <div class="form-help">Your company address</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- SEO Settings -->
                    <div id="seo" class="tab-content">
                        <div class="form-section">
                            <h3>Search Engine Optimization</h3>
                            <div class="form-group">
                                <label for="meta_keywords">Meta Keywords</label>
                                <input type="text" name="meta_keywords" id="meta_keywords" value="<?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?>">
                                <div class="form-help">Comma-separated keywords for SEO</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="google_analytics_id">Google Analytics ID</label>
                                <input type="text" name="google_analytics_id" id="google_analytics_id" value="<?php echo htmlspecialchars($settings['google_analytics_id'] ?? ''); ?>">
                                <div class="form-help">Your Google Analytics tracking ID</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Appearance Settings -->
                    <div id="appearance" class="tab-content">
                        <div class="form-section">
                            <h3>Logo & Branding</h3>
                            <div class="form-group">
                                <label for="logo_path">Company Logo</label>
                                <div class="image-upload-group">
                                    <input type="file" id="logo_file" accept="image/*" onchange="uploadLogo(this)">
                                    <img id="logo_preview" class="image-preview" src="<?php echo !empty($settings['logo_path']) ? '../' . htmlspecialchars($settings['logo_path']) : 'https://via.placeholder.com/60x60/f97316/ffffff?text=LOGO'; ?>" alt="Logo Preview">
                                </div>
                                <input type="hidden" name="logo_path" id="logo_path" value="<?php echo htmlspecialchars($settings['logo_path'] ?? ''); ?>">
                                <div class="form-help">Upload your company logo (recommended size: 200x60px)</div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h3>Hero Section</h3>
                            <div class="form-group">
                                <label for="hero_title">Hero Title</label>
                                <input type="text" name="hero_title" id="hero_title" value="<?php echo htmlspecialchars($settings['hero_title'] ?? ''); ?>">
                                <div class="form-help">Main heading in hero section</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="hero_subtitle">Hero Subtitle</label>
                                <textarea name="hero_subtitle" id="hero_subtitle"><?php echo htmlspecialchars($settings['hero_subtitle'] ?? ''); ?></textarea>
                                <div class="form-help">Subtitle text in hero section</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
        
        function uploadLogo(input) {
            const file = input.files[0];
            if (file) {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('action', 'upload');
                formData.append('subdir', 'logos');
                
                fetch('upload_handler.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('logo_preview').src = data.file_url;
                        document.getElementById('logo_path').value = data.file_path;
                    } else {
                        alert('Upload failed: ' + data.error);
                    }
                })
                .catch(error => {
                    alert('Upload failed: ' + error.message);
                });
            }
        }
    </script>
</body>
</html>
