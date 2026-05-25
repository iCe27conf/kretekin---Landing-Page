<?php
// Database configuration
define('DB_TYPE', 'sqlite');
define('DB_FILE', __DIR__ . '/data/database.sqlite');

// Site configuration
define('SITE_NAME', 'KreTekIn CMS');
define('SITE_VERSION', '1.0.0');

// Authentication
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // Change this in production!

// Session configuration
ini_set('session.cookie_httponly', 1);
session_start();

// Helper function to get database connection
function getDB() {
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO('sqlite:' . DB_FILE);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            initDatabase($db);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    return $db;
}

// Initialize database tables
function initDatabase($db) {
    // Content table for dynamic content
    $db->exec("CREATE TABLE IF NOT EXISTS content (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        section TEXT NOT NULL,
        key_name TEXT NOT NULL,
        value TEXT,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(section, key_name)
    )");
    
    // Portfolio items table
    $db->exec("CREATE TABLE IF NOT EXISTS portfolio_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        category TEXT,
        client TEXT,
        project_date TEXT,
        project_url TEXT,
        description TEXT,
        image_url TEXT,
        images TEXT,
        status INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Testimonials table
    $db->exec("CREATE TABLE IF NOT EXISTS testimonials (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        company TEXT,
        location TEXT,
        testimonial TEXT NOT NULL,
        image_url TEXT,
        status INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Facts/Counters table
    $db->exec("CREATE TABLE IF NOT EXISTS facts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        icon TEXT,
        number INTEGER DEFAULT 0,
        label TEXT,
        status INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Contact messages table
    $db->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        subject TEXT,
        message TEXT NOT NULL,
        status TEXT DEFAULT 'new',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Skills table
    $db->exec("CREATE TABLE IF NOT EXISTS skills (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        percentage INTEGER DEFAULT 0,
        category TEXT,
        status INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Services table
    $db->exec("CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        icon TEXT,
        color_class TEXT,
        status INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Site settings table
    $db->exec("CREATE TABLE IF NOT EXISTS site_settings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        setting_key TEXT UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Login function
function login($username, $password) {
    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        return true;
    }
    return false;
}

// Logout function
function logout() {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Get content by section and key
function getContent($section, $key) {
    $db = getDB();
    $stmt = $db->prepare("SELECT value FROM content WHERE section = :section AND key_name = :key");
    $stmt->execute(['section' => $section, 'key' => $key]);
    $result = $stmt->fetchColumn();
    return $result !== false ? $result : null;
}

// Update content
function updateContent($section, $key, $value) {
    $db = getDB();
    $stmt = $db->prepare("INSERT OR REPLACE INTO content (section, key_name, value, updated_at) VALUES (:section, :key, :value, CURRENT_TIMESTAMP)");
    return $stmt->execute(['section' => $section, 'key' => $key, 'value' => $value]);
}

// Get all portfolio items
function getPortfolioItems($status = null) {
    $db = getDB();
    if ($status !== null) {
        $stmt = $db->prepare("SELECT * FROM portfolio_items WHERE status = :status ORDER BY created_at DESC");
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $db->query("SELECT * FROM portfolio_items ORDER BY created_at DESC");
    }
    return $stmt->fetchAll();
}

// Get all testimonials
function getTestimonials($status = null) {
    $db = getDB();
    if ($status !== null) {
        $stmt = $db->prepare("SELECT * FROM testimonials WHERE status = :status ORDER BY created_at DESC");
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $db->query("SELECT * FROM testimonials ORDER BY created_at DESC");
    }
    return $stmt->fetchAll();
}

// Get all facts
function getFacts($status = null) {
    $db = getDB();
    if ($status !== null) {
        $stmt = $db->prepare("SELECT * FROM facts WHERE status = :status ORDER BY id ASC");
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $db->query("SELECT * FROM facts ORDER BY id ASC");
    }
    return $stmt->fetchAll();
}

// Get all skills
function getSkills($status = null) {
    $db = getDB();
    if ($status !== null) {
        $stmt = $db->prepare("SELECT * FROM skills WHERE status = :status ORDER BY id ASC");
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $db->query("SELECT * FROM skills ORDER BY id ASC");
    }
    return $stmt->fetchAll();
}

// Get all services
function getServices($status = null) {
    $db = getDB();
    if ($status !== null) {
        $stmt = $db->prepare("SELECT * FROM services WHERE status = :status ORDER BY id ASC");
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $db->query("SELECT * FROM services ORDER BY id ASC");
    }
    return $stmt->fetchAll();
}

// Get contact messages
function getContactMessages($status = null) {
    $db = getDB();
    if ($status !== null) {
        $stmt = $db->prepare("SELECT * FROM contact_messages WHERE status = :status ORDER BY created_at DESC");
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
    }
    return $stmt->fetchAll();
}

// Get site setting
function getSiteSetting($key) {
    $db = getDB();
    $stmt = $db->prepare("SELECT setting_value FROM site_settings WHERE setting_key = :key");
    $stmt->execute(['key' => $key]);
    $result = $stmt->fetchColumn();
    return $result !== false ? $result : null;
}

// Update site setting
function updateSiteSetting($key, $value) {
    $db = getDB();
    $stmt = $db->prepare("INSERT OR REPLACE INTO site_settings (setting_key, setting_value, updated_at) VALUES (:key, :value, CURRENT_TIMESTAMP)");
    return $stmt->execute(['key' => $key, 'value' => $value]);
}

// Save contact message
function saveContactMessage($name, $email, $subject, $message) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
    return $stmt->execute(['name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message]);
}

// Upload file helper
function uploadFile($file, $targetDir = 'uploads/') {
    if (!isset($file['error']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Invalid file upload'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error code: ' . $file['error']];
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File too large'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = __DIR__ . '/' . $targetDir . $filename;
    
    if (!is_dir(__DIR__ . '/' . $targetDir)) {
        mkdir(__DIR__ . '/' . $targetDir, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $targetDir . $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

?>
