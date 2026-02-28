<?php
require_once 'auth.php';
$auth->requireLogin();

// Create uploads directory if it doesn't exist
$uploadDir = '../uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Create subdirectories
$subdirs = ['gallery', 'projects', 'products', 'testimonials', 'logos'];
foreach ($subdirs as $subdir) {
    if (!file_exists($uploadDir . $subdir)) {
        mkdir($uploadDir . $subdir, 0755, true);
    }
}

class ImageUploader {
    private $uploadDir;
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $maxFileSize = 5 * 1024 * 1024; // 5MB
    
    public function __construct($uploadDir) {
        $this->uploadDir = $uploadDir;
    }
    
    public function upload($file, $subdir = 'gallery') {
        // Check if file was uploaded
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new Exception('No file uploaded or invalid upload');
        }
        
        // Check file size
        if ($file['size'] > $this->maxFileSize) {
            throw new Exception('File size exceeds maximum allowed size of 5MB');
        }
        
        // Check file type
        $fileInfo = pathinfo($file['name']);
        $extension = strtolower($fileInfo['extension']);
        
        if (!in_array($extension, $this->allowedTypes)) {
            throw new Exception('Invalid file type. Allowed types: ' . implode(', ', $this->allowedTypes));
        }
        
        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $targetDir = $this->uploadDir . $subdir . '/';
        $targetPath = $targetDir . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new Exception('Failed to move uploaded file');
        }
        
        // Return relative path for database storage
        return 'uploads/' . $subdir . '/' . $filename;
    }
    
    public function delete($filePath) {
        $fullPath = '../' . $filePath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}

// Handle AJAX upload request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload') {
    try {
        $uploader = new ImageUploader($uploadDir);
        $subdir = $_POST['subdir'] ?? 'gallery';
        $filePath = $uploader->upload($_FILES['file'], $subdir);
        
        // Return success response
        echo json_encode([
            'success' => true,
            'file_path' => $filePath,
            'file_url' => '../' . $filePath
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
    exit();
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    try {
        $uploader = new ImageUploader($uploadDir);
        $filePath = $_POST['file_path'] ?? '';
        
        if ($uploader->delete($filePath)) {
            echo json_encode(['success' => true]);
        } else {
            throw new Exception('Failed to delete file');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
    exit();
}
?>
