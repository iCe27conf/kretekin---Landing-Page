<?php
require_once '../config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$message = '';
$error = '';

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM portfolio_items WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header('Location: portfolio.php');
    exit;
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $client = $_POST['client'] ?? '';
    $description = $_POST['description'] ?? '';
    $status = $_POST['status'] ?? 1;
    
    if ($title) {
        $stmt = $db->prepare("INSERT INTO portfolio_items (title, category, client, description, status) VALUES (:title, :category, :client, :description, :status)");
        $stmt->execute(['title' => $title, 'category' => $category, 'client' => $client, 'description' => $description, 'status' => $status]);
        $message = "Portfolio item added successfully!";
    }
}

$items = getPortfolioItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Management - <?php echo SITE_NAME; ?></title>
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
                <a class="nav-link active" href="portfolio.php"><i class="bi bi-briefcase"></i> Portfolio</a>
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
            <h2>Portfolio Management</h2>
            <p class="text-muted">Manage your portfolio projects</p>
            
            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            
            <div class="card mb-4">
                <div class="card-header"><h5>Add New Portfolio Item</h5></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Project Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" name="category" placeholder="e.g., Web Design">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Client</label>
                                <input type="text" class="form-control" name="client">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <button type="submit" name="add" class="btn btn-primary">Add Project</button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header"><h5>Existing Projects</h5></div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Client</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo $item['id']; ?></td>
                                <td><?php echo htmlspecialchars($item['title']); ?></td>
                                <td><?php echo htmlspecialchars($item['category'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($item['client'] ?? '-'); ?></td>
                                <td><span class="badge bg-<?php echo $item['status'] ? 'success' : 'secondary'; ?>"><?php echo $item['status'] ? 'Active' : 'Inactive'; ?></span></td>
                                <td><a href="?delete&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a></td>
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
