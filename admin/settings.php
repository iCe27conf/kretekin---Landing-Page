<?php
require_once '../config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'site_title' => $_POST['site_title'] ?? '',
        'site_description' => $_POST['site_description'] ?? '',
        'contact_email' => $_POST['contact_email'] ?? '',
        'contact_phone' => $_POST['contact_phone'] ?? '',
        'contact_address' => $_POST['contact_address'] ?? '',
        'social_linkedin' => $_POST['social_linkedin'] ?? '',
        'social_facebook' => $_POST['social_facebook'] ?? '',
        'social_instagram' => $_POST['social_instagram'] ?? '',
        'social_youtube' => $_POST['social_youtube'] ?? ''
    ];
    
    $allSaved = true;
    foreach ($settings as $key => $value) {
        if (!updateSiteSetting($key, $value)) {
            $allSaved = false;
        }
    }
    
    if ($allSaved) {
        $message = "Settings saved successfully!";
    } else {
        $error = "Failed to save some settings.";
    }
}

// Get current settings
$currentSettings = [];
$db = getDB();
$allSettings = $db->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll();
foreach ($allSettings as $setting) {
    $currentSettings[$setting['setting_key']] = $setting['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - <?php echo SITE_NAME; ?></title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100vh; overflow-y: auto; }
        .admin-sidebar .brand { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .admin-sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; border-left: 3px solid transparent; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { color: white; background: rgba(255,255,255,0.1); border-left-color: #667eea; }
        .admin-sidebar .nav-link i { margin-right: 10px; }
        .admin-content { flex: 1; margin-left: 250px; padding: 30px; background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="brand"><h4><?php echo SITE_NAME; ?></h4><small>v<?php echo SITE_VERSION; ?></small></div>
            <nav class="nav flex-column mt-3">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link" href="content.php"><i class="bi bi-file-text"></i> Content</a>
                <a class="nav-link" href="portfolio.php"><i class="bi bi-briefcase"></i> Portfolio</a>
                <a class="nav-link" href="testimonials.php"><i class="bi bi-chat-quote"></i> Testimonials</a>
                <a class="nav-link" href="skills.php"><i class="bi bi-bar-chart"></i> Skills</a>
                <a class="nav-link" href="services.php"><i class="bi bi-gear"></i> Services</a>
                <a class="nav-link" href="facts.php"><i class="bi bi-counter"></i> Facts</a>
                <a class="nav-link" href="messages.php"><i class="bi bi-envelope"></i> Messages</a>
                <a class="nav-link active" href="settings.php"><i class="bi bi-sliders"></i> Settings</a>
                <a class="nav-link" href="?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="admin-content">
            <h2>Site Settings</h2>
            <p class="text-muted">Configure your website settings</p>
            
            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <h5 class="mb-3">General Settings</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Site Title</label>
                                <input type="text" class="form-control" name="site_title" value="<?php echo htmlspecialchars($currentSettings['site_title'] ?? 'KreTekIn - International'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Email</label>
                                <input type="email" class="form-control" name="contact_email" value="<?php echo htmlspecialchars($currentSettings['contact_email'] ?? 'flutter.tes@gmail.com'); ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Site Description</label>
                            <textarea class="form-control" name="site_description" rows="3"><?php echo htmlspecialchars($currentSettings['site_description'] ?? ''); ?></textarea>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Contact Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="contact_phone" value="<?php echo htmlspecialchars($currentSettings['contact_phone'] ?? '+1 5589 55488 55s'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" name="contact_address" value="<?php echo htmlspecialchars($currentSettings['contact_address'] ?? 'KreTekIn, South Jakarta, Indonesia 12560'); ?>">
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Social Media Links</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" class="form-control" name="social_linkedin" value="<?php echo htmlspecialchars($currentSettings['social_linkedin'] ?? 'https://www.linkedin.com/in/dimasismuhazhar/'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Facebook</label>
                                <input type="url" class="form-control" name="social_facebook" value="<?php echo htmlspecialchars($currentSettings['social_facebook'] ?? 'https://www.facebook.com/dmz.i.hazhar'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Instagram</label>
                                <input type="url" class="form-control" name="social_instagram" value="<?php echo htmlspecialchars($currentSettings['social_instagram'] ?? 'https://www.instagram.com/dimas.ismu/'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">YouTube</label>
                                <input type="url" class="form-control" name="social_youtube" value="<?php echo htmlspecialchars($currentSettings['social_youtube'] ?? 'https://www.youtube.com/@dmzismu'); ?>">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary mt-3">Save Settings</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
