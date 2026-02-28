<?php
require_once 'auth.php';
$auth->requireLogin();

// Handle gallery operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $stmt = $db->query("INSERT INTO gallery_images (title, description, image_path, category, alt_text, display_order) VALUES (?, ?, ?, ?, ?, ?)", [
                    $_POST['title'],
                    $_POST['description'],
                    $_POST['image_path'],
                    $_POST['category'],
                    $_POST['alt_text'],
                    $_POST['display_order'] ?? 0
                ]);
                $success = "Gallery image added successfully!";
                break;
                
            case 'update':
                $stmt = $db->query("UPDATE gallery_images SET title = ?, description = ?, category = ?, alt_text = ?, display_order = ?, status = ? WHERE id = ?", [
                    $_POST['title'],
                    $_POST['description'],
                    $_POST['category'],
                    $_POST['alt_text'],
                    $_POST['display_order'] ?? 0,
                    $_POST['status'],
                    $_POST['id']
                ]);
                $success = "Gallery image updated successfully!";
                break;
                
            case 'delete':
                // Get image path before deleting
                $image = $db->query("SELECT image_path FROM gallery_images WHERE id = ?", [$_POST['id']])->fetch();
                if ($image) {
                    // Delete physical file
                    require_once 'upload_handler.php';
                    $uploader = new ImageUploader('../uploads/');
                    $uploader->delete($image['image_path']);
                }
                
                $stmt = $db->query("DELETE FROM gallery_images WHERE id = ?", [$_POST['id']]);
                $success = "Gallery image deleted successfully!";
                break;
        }
    }
}

// Get gallery images
$galleryImages = $db->query("SELECT * FROM gallery_images ORDER BY display_order ASC, created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management - Admin Portal</title>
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
        
        /* Sidebar (same as dashboard) */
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
        
        .btn-secondary {
            background: #64748b;
        }
        
        .btn-secondary:hover {
            background: #475569;
        }
        
        .btn-danger {
            background: #ef4444;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .gallery-item {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-2px);
        }
        
        .gallery-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f1f5f9;
        }
        
        .gallery-content {
            padding: 1.5rem;
        }
        
        .gallery-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .gallery-description {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .gallery-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .gallery-category {
            background: #e0e7ff;
            color: #4f46e5;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 500;
        }
        
        .gallery-status {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 500;
        }
        
        .status-active {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-inactive {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .gallery-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .modal-header h2 {
            color: #1e293b;
            font-size: 1.2rem;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #64748b;
            margin-left: auto;
        }
        
        .modal-body {
            padding: 1.5rem;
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
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .image-upload {
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }
        
        .image-upload:hover {
            border-color: #f97316;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: 8px;
        }
        
        .success-message {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #16a34a;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .error-message {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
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
                <a href="settings.php" class="menu-item">
                    <i class="fas fa-cog"></i> Website Settings
                </a>
                <a href="gallery.php" class="menu-item active">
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
                <h1>Gallery Management</h1>
                <button class="btn" onclick="openModal()">Add New Image</button>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Gallery Grid -->
            <div class="gallery-grid">
                <?php foreach ($galleryImages as $image): ?>
                    <div class="gallery-item">
                        <img src="../<?php echo htmlspecialchars($image['image_path']); ?>" alt="<?php echo htmlspecialchars($image['alt_text']); ?>" class="gallery-image">
                        <div class="gallery-content">
                            <h3 class="gallery-title"><?php echo htmlspecialchars($image['title']); ?></h3>
                            <p class="gallery-description"><?php echo htmlspecialchars(substr($image['description'], 0, 100)) . '...'; ?></p>
                            <div class="gallery-meta">
                                <span class="gallery-category"><?php echo htmlspecialchars($image['category']); ?></span>
                                <span class="gallery-status status-<?php echo $image['status']; ?>">
                                    <?php echo $image['status']; ?>
                                </span>
                            </div>
                            <div class="gallery-actions">
                                <button class="btn btn-small btn-secondary" onclick="editImage(<?php echo $image['id']; ?>)">Edit</button>
                                <button class="btn btn-small btn-danger" onclick="deleteImage(<?php echo $image['id']; ?>)">Delete</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Gallery Image</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="imageForm">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" id="imageId">
                    
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" name="title" id="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select name="category" id="category">
                            <option value="general">General</option>
                            <option value="sports">Sports</option>
                            <option value="gym">Gym</option>
                            <option value="arena">Arena</option>
                            <option value="installation">Installation</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="alt_text">Alt Text</label>
                        <input type="text" name="alt_text" id="alt_text">
                    </div>
                    
                    <div class="form-group">
                        <label for="display_order">Display Order</label>
                        <input type="number" name="display_order" id="display_order" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Image Upload</label>
                        <div class="image-upload" onclick="document.getElementById('imageFile').click()">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #64748b; margin-bottom: 0.5rem;"></i>
                            <p>Click to upload image or drag and drop</p>
                            <p style="font-size: 0.8rem; color: #64748b;">PNG, JPG, GIF up to 5MB</p>
                            <input type="file" id="imageFile" accept="image/*" style="display: none;" onchange="handleImageUpload(this)">
                        </div>
                        <img id="imagePreview" class="image-preview" style="display: none;">
                        <input type="hidden" name="image_path" id="image_path">
                    </div>
                    
                    <button type="submit" class="btn">Save Image</button>
                </form>
            </div>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        let currentImageData = {};
        
        function openModal(imageData = null) {
            const modal = document.getElementById('imageModal');
            const form = document.getElementById('imageForm');
            const title = document.getElementById('modalTitle');
            
            if (imageData) {
                title.textContent = 'Edit Gallery Image';
                form.action.value = 'update';
                document.getElementById('imageId').value = imageData.id;
                document.getElementById('title').value = imageData.title;
                document.getElementById('description').value = imageData.description;
                document.getElementById('category').value = imageData.category;
                document.getElementById('alt_text').value = imageData.alt_text;
                document.getElementById('display_order').value = imageData.display_order;
                document.getElementById('status').value = imageData.status;
                
                if (imageData.image_path) {
                    document.getElementById('imagePreview').src = '../' + imageData.image_path;
                    document.getElementById('imagePreview').style.display = 'block';
                    document.getElementById('image_path').value = imageData.image_path;
                }
                
                currentImageData = imageData;
            } else {
                title.textContent = 'Add Gallery Image';
                form.reset();
                form.action.value = 'add';
                document.getElementById('imagePreview').style.display = 'none';
            }
            
            modal.classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('imageModal').classList.remove('active');
        }
        
        function editImage(id) {
            fetch('gallery_api.php?action=get&id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        openModal(data.image);
                    }
                });
        }
        
        function deleteImage(id) {
            if (confirm('Are you sure you want to delete this image?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function handleImageUpload(input) {
            const file = input.files[0];
            if (file) {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('action', 'upload');
                formData.append('subdir', 'gallery');
                
                fetch('upload_handler.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('imagePreview').src = data.file_url;
                        document.getElementById('imagePreview').style.display = 'block';
                        document.getElementById('image_path').value = data.file_path;
                    } else {
                        alert('Upload failed: ' + data.error);
                    }
                })
                .catch(error => {
                    alert('Upload failed: ' + error.message);
                });
            }
        }
        
        // Form submission
        document.getElementById('imageForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            fetch('gallery.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(() => {
                location.reload();
            });
        });
    </script>
</body>
</html>
