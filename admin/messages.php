<?php
require_once '../config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = getDB();

// Handle status update
if (isset($_GET['mark']) && isset($_GET['id'])) {
    $stmt = $db->prepare("UPDATE contact_messages SET status = :status WHERE id = :id");
    $stmt->execute(['status' => $_GET['mark'], 'id' => $_GET['id']]);
    header('Location: messages.php');
    exit;
}

$messages = getContactMessages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - <?php echo SITE_NAME; ?></title>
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
                <a class="nav-link active" href="messages.php"><i class="bi bi-envelope"></i> Messages</a>
                <a class="nav-link" href="settings.php"><i class="bi bi-sliders"></i> Settings</a>
                <a class="nav-link" href="?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="admin-content">
            <h2>Contact Messages</h2>
            <p class="text-muted">View and manage messages from your website</p>
            
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                            <tr class="<?php echo $msg['status'] === 'new' ? 'table-primary' : ''; ?>">
                                <td><?php echo $msg['id']; ?></td>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <td><?php echo htmlspecialchars(substr($msg['message'], 0, 100)); ?><?php echo strlen($msg['message']) > 100 ? '...' : ''; ?></td>
                                <td><span class="badge bg-<?php echo $msg['status'] === 'new' ? 'danger' : 'success'; ?>"><?php echo $msg['status']; ?></span></td>
                                <td><?php echo $msg['created_at']; ?></td>
                                <td>
                                    <?php if ($msg['status'] === 'new'): ?>
                                        <a href="?mark=read&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-success">Mark Read</a>
                                    <?php else: ?>
                                        <a href="?mark=new&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-warning">Mark New</a>
                                    <?php endif; ?>
                                    <a href="mailto:<?php echo urlencode($msg['email']); ?>" class="btn btn-sm btn-primary">Reply</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
