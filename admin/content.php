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
    $section = $_POST['section'] ?? '';
    $key = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';
    
    if ($section && $key) {
        if (updateContent($section, $key, $value)) {
            $message = "Content updated successfully!";
        } else {
            $error = "Failed to update content.";
        }
    }
}

// Get all content
$db = getDB();
$allContent = $db->query("SELECT * FROM content ORDER BY section, key_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Management - <?php echo SITE_NAME; ?></title>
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
                <a class="nav-link active" href="content.php"><i class="bi bi-file-text"></i> Content</a>
                <a class="nav-link" href="portfolio.php"><i class="bi bi-briefcase"></i> Portfolio</a>
                <a class="nav-link" href="testimonials.php"><i class="bi bi-chat-quote"></i> Testimonials</a>
                <a class="nav-link" href="skills.php"><i class="bi bi-bar-chart"></i> Skills</a>
                <a class="nav-link" href="services.php"><i class="bi bi-gear"></i> Services</a>
                <a class="nav-link" href="facts.php"><i class="bi bi-counter"></i> Facts</a>
                <a class="nav-link" href="messages.php"><i class="bi bi-envelope"></i> Messages</a>
                <a class="nav-link" href="settings.php"><i class="bi bi-sliders"></i> Settings</a>
                <a class="nav-link" href="?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="admin-content">
            <h2>Content Management</h2>
            <p class="text-muted">Edit dynamic content for your website sections</p>
            
            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header"><h5>Add/Edit Content</h5></div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Section</label>
                                    <input type="text" class="form-control" name="section" placeholder="e.g., hero, about, contact" required>
                                    <small class="text-muted">Section name (hero, about, facts, skills, services, testimonials, contact)</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Key</label>
                                    <input type="text" class="form-control" name="key" placeholder="e.g., title, description" required>
                                    <small class="text-muted">Content identifier</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Value</label>
                                    <textarea class="form-control" name="value" rows="5" placeholder="Content value"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Content</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header"><h5>Existing Content</h5></div>
                        <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead><tr><th>Section</th><th>Key</th><th>Value</th></tr></thead>
                                <tbody>
                                    <?php foreach ($allContent as $item): ?>
                                    <tr>
                                        <td><span class="badge bg-primary"><?php echo htmlspecialchars($item['section']); ?></span></td>
                                        <td><?php echo htmlspecialchars($item['key_name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($item['value'], 0, 50)); ?><?php echo strlen($item['value']) > 50 ? '...' : ''; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
