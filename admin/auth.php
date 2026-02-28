<?php
session_start();
require_once '../config/database.php';

class Auth {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function login($username, $password) {
        try {
            $stmt = $this->db->query("SELECT * FROM admin_users WHERE username = ? AND status = 'active'", [$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_role'] = $user['role'];
                $_SESSION['admin_name'] = $user['full_name'];
                
                // Update last login
                $this->db->query("UPDATE admin_users SET last_login = NOW() WHERE id = ?", [$user['id']]);
                
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            // Log error but don't expose details to user
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: login.php');
        exit();
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['admin_id']);
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['admin_id'],
                'username' => $_SESSION['admin_username'],
                'role' => $_SESSION['admin_role'],
                'name' => $_SESSION['admin_name']
            ];
        }
        return null;
    }
    
    public function hasRole($role) {
        $user = $this->getCurrentUser();
        return $user && $user['role'] === $role;
    }
    
    public function canAccess($requiredRole = 'admin') {
        $user = $this->getCurrentUser();
        if (!$user) return false;
        
        $roles = ['editor' => 1, 'admin' => 2, 'super_admin' => 3];
        $userLevel = $roles[$user['role']] ?? 0;
        $requiredLevel = $roles[$requiredRole] ?? 2;
        
        return $userLevel >= $requiredLevel;
    }
}

$auth = new Auth($db);

// Handle login POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if ($auth->login($username, $password)) {
        header('Location: index.php');
        exit();
    } else {
        $error = "Invalid username or password";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    $auth->logout();
}
?>
