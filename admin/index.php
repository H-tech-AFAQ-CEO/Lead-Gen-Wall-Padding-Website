<?php
require_once 'auth.php';
$auth->requireLogin();

$user = $auth->getCurrentUser();

// Get dashboard statistics
$totalContacts = $db->query("SELECT COUNT(*) as count FROM contact_submissions WHERE status = 'new'")->fetch()['count'];
$totalProjects = $db->query("SELECT COUNT(*) as count FROM projects")->fetch()['count'];
$totalGallery = $db->query("SELECT COUNT(*) as count FROM gallery_images")->fetch()['count'];
$totalProducts = $db->query("SELECT COUNT(*) as count FROM products")->fetch()['count'];

// Get recent submissions
$recentContacts = $db->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Portal</title>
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
        
        .top-bar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h1 {
            color: #1e293b;
            font-size: 1.5rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #f97316;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #dc2626;
        }
        
        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #f97316;
        }
        
        .stat-card h3 {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .stat-card .stat-link {
            color: #f97316;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .stat-card .stat-link:hover {
            text-decoration: underline;
        }
        
        /* Recent Activity */
        .recent-activity {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .recent-activity h2 {
            color: #1e293b;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        
        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .activity-name {
            font-weight: 600;
            color: #1e293b;
        }
        
        .activity-time {
            font-size: 0.8rem;
            color: #64748b;
        }
        
        .activity-message {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-new {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-read {
            background: #fef3c7;
            color: #d97706;
        }
        
        .status-responded {
            background: #e0e7ff;
            color: #4f46e5;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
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
                <a href="index.php" class="menu-item active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="settings.php" class="menu-item">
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
                    <?php if ($totalContacts > 0): ?>
                        <span style="background: #ef4444; color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; margin-left: 0.5rem;">
                            <?php echo $totalContacts; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="users.php" class="menu-item">
                    <i class="fas fa-users"></i> Admin Users
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?php echo htmlspecialchars($user['name']); ?></div>
                        <div style="font-size: 0.8rem; color: #64748b;"><?php echo htmlspecialchars($user['role']); ?></div>
                    </div>
                    <a href="?logout=1" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Dashboard Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>New Messages</h3>
                    <div class="stat-number"><?php echo $totalContacts; ?></div>
                    <a href="contacts.php" class="stat-link">View Messages →</a>
                </div>
                
                <div class="stat-card">
                    <h3>Total Projects</h3>
                    <div class="stat-number"><?php echo $totalProjects; ?></div>
                    <a href="projects.php" class="stat-link">Manage Projects →</a>
                </div>
                
                <div class="stat-card">
                    <h3>Gallery Images</h3>
                    <div class="stat-number"><?php echo $totalGallery; ?></div>
                    <a href="gallery.php" class="stat-link">Manage Gallery →</a>
                </div>
                
                <div class="stat-card">
                    <h3>Products</h3>
                    <div class="stat-number"><?php echo $totalProducts; ?></div>
                    <a href="products.php" class="stat-link">Manage Products →</a>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h2>Recent Contact Messages</h2>
                <?php if (empty($recentContacts)): ?>
                    <p style="color: #64748b; text-align: center; padding: 2rem;">No recent messages</p>
                <?php else: ?>
                    <?php foreach ($recentContacts as $contact): ?>
                        <div class="activity-item">
                            <div class="activity-header">
                                <div class="activity-name"><?php echo htmlspecialchars($contact['name']); ?></div>
                                <div class="activity-time"><?php echo date('M j, Y H:i', strtotime($contact['created_at'])); ?></div>
                            </div>
                            <div class="activity-message">
                                <?php echo htmlspecialchars(substr($contact['message'], 0, 100)) . '...'; ?>
                            </div>
                            <div style="margin-top: 0.5rem;">
                                <span class="status-badge status-<?php echo $contact['status']; ?>">
                                    <?php echo $contact['status']; ?>
                                </span>
                                <a href="contacts.php" style="margin-left: 1rem; color: #f97316; text-decoration: none; font-size: 0.9rem;">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
