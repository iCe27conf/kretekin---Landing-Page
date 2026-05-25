<?php
require_once '../config.php';

// Check authentication
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    logout();
}

// Get statistics
$db = getDB();
$stats = [
    'portfolio' => $db->query("SELECT COUNT(*) FROM portfolio_items")->fetchColumn(),
    'testimonials' => $db->query("SELECT COUNT(*) FROM testimonials")->fetchColumn(),
    'skills' => $db->query("SELECT COUNT(*) FROM skills")->fetchColumn(),
    'services' => $db->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'messages' => $db->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn(),
    'facts' => $db->query("SELECT COUNT(*) FROM facts")->fetchColumn()
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .admin-sidebar { 
            width: 250px; 
            background: #2c3e50; 
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar .brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .admin-sidebar .brand h4 { margin: 0; font-size: 1.2rem; }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-left: 3px solid transparent;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: #667eea;
        }
        .admin-sidebar .nav-link i { margin-right: 10px; }
        .admin-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
            background: #f8f9fa;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card .icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 15px;
        }
        .stat-card h3 { margin: 0; font-size: 2rem; color: #333; }
        .stat-card p { margin: 0; color: #666; }
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="brand">
                <h4><?php echo SITE_NAME; ?></h4>
                <small>v<?php echo SITE_VERSION; ?></small>
            </div>
            <nav class="nav flex-column mt-3">
                <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link" href="content.php"><i class="bi bi-file-text"></i> Content</a>
                <a class="nav-link" href="portfolio.php"><i class="bi bi-briefcase"></i> Portfolio</a>
                <a class="nav-link" href="testimonials.php"><i class="bi bi-chat-quote"></i> Testimonials</a>
                <a class="nav-link" href="skills.php"><i class="bi bi-bar-chart"></i> Skills</a>
                <a class="nav-link" href="services.php"><i class="bi bi-gear"></i> Services</a>
                <a class="nav-link" href="facts.php"><i class="bi bi-counter"></i> Facts</a>
                <a class="nav-link" href="messages.php"><i class="bi bi-envelope"></i> Messages <span class="badge bg-danger"><?php echo $stats['messages']; ?></span></a>
                <a class="nav-link" href="settings.php"><i class="bi bi-sliders"></i> Settings</a>
                <a class="nav-link" href="?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="admin-content">
            <div class="welcome-banner">
                <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
                <p>Manage your website content from here.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-briefcase"></i></div>
                        <h3><?php echo $stats['portfolio']; ?></h3>
                        <p>Portfolio Items</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-chat-quote"></i></div>
                        <h3><?php echo $stats['testimonials']; ?></h3>
                        <p>Testimonials</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-bar-chart"></i></div>
                        <h3><?php echo $stats['skills']; ?></h3>
                        <p>Skills</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-gear"></i></div>
                        <h3><?php echo $stats['services']; ?></h3>
                        <p>Services</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-counter"></i></div>
                        <h3><?php echo $stats['facts']; ?></h3>
                        <p>Facts</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-envelope"></i></div>
                        <h3><?php echo $stats['messages']; ?></h3>
                        <p>New Messages</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-5">
                <h4>Quick Actions</h4>
                <div class="d-flex gap-2 mt-3">
                    <a href="content.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Content</a>
                    <a href="portfolio.php" class="btn btn-outline-primary"><i class="bi bi-image"></i> Manage Portfolio</a>
                    <a href="messages.php" class="btn btn-outline-success"><i class="bi bi-inbox"></i> View Messages</a>
                    <a href="../index.php" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
