<?php
require_once '../config.php';
if (!isLoggedIn()) { header('Location: login.php'); exit; }
$db = getDB(); $message = ''; $error = '';
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM facts WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]); header('Location: facts.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $icon = $_POST['icon'] ?? ''; $number = $_POST['number'] ?? 0; $label = $_POST['label'] ?? ''; $status = $_POST['status'] ?? 1;
    if ($label) {
        $stmt = $db->prepare("INSERT INTO facts (icon, number, label, status) VALUES (:icon, :number, :label, :status)");
        $stmt->execute(['icon'=>$icon, 'number'=>$number, 'label'=>$label, 'status'=>$status]);
        $message = "Fact added!";
    }
}
$items = getFacts();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Facts - CMS</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<style>.admin-wrapper{display:flex;min-height:100vh}.admin-sidebar{width:250px;background:#2c3e50;color:white;position:fixed;height:100vh}.admin-sidebar .nav-link{color:rgba(255,255,255,0.8);padding:12px 20px;border-left:3px solid transparent}.admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{color:white;background:rgba(255,255,255,0.1);border-left-color:#667eea}.admin-content{flex:1;margin-left:250px;padding:30px;background:#f8f9fa}</style></head><body>
<div class="admin-wrapper"><aside class="admin-sidebar"><div class="brand p-3 text-center border-bottom"><h4>KreTekIn CMS</h4></div>
<nav class="nav flex-column mt-3"><a class="nav-link" href="dashboard.php">Dashboard</a><a class="nav-link" href="content.php">Content</a>
<a class="nav-link" href="portfolio.php">Portfolio</a><a class="nav-link" href="testimonials.php">Testimonials</a>
<a class="nav-link" href="skills.php">Skills</a><a class="nav-link" href="services.php">Services</a><a class="nav-link active" href="facts.php">Facts</a>
<a class="nav-link" href="messages.php">Messages</a><a class="nav-link" href="settings.php">Settings</a><a class="nav-link" href="?logout=1">Logout</a></nav></aside>
<main class="admin-content"><h2>Facts/Counters Management</h2><?php if($message):?><div class="alert alert-success"><?php echo $message;?></div><?php endif;?>
<div class="card mb-4"><div class="card-header"><h5>Add Fact/Counter</h5></div><div class="card-body"><form method="POST">
<div class="row"><div class="col-md-4 mb-3"><label>Icon Class</label><input type="text" class="form-control" name="icon" placeholder="e.g., bi bi-users"></div>
<div class="col-md-4 mb-3"><label>Number</label><input type="number" class="form-control" name="number" value="324"></div>
<div class="col-md-4 mb-3"><label>Label</label><input type="text" class="form-control" name="label" placeholder="e.g., Happy Clients" required></div></div>
<div class="mb-3"><label>Status</label><select class="form-select" name="status"><option value="1">Active</option><option value="0">Inactive</option></select></div>
<button type="submit" name="add" class="btn btn-primary">Add Fact</button></form></div></div>
<div class="card"><div class="card-header"><h5>Existing Facts</h5></div><div class="card-body"><table class="table"><thead><tr><th>ID</th><th>Icon</th><th>Number</th><th>Label</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($items as $item):?><tr><td><?php echo $item['id'];?></td><td><?php echo htmlspecialchars($item['icon']??'-');?></td>
<td><?php echo $item['number'];?></td><td><?php echo htmlspecialchars($item['label']);?></td>
<td><span class="badge bg-<?php echo $item['status']?'success':'secondary';?>"><?php echo $item['status']?'Active':'Inactive';?></span></td>
<td><a href="?delete&id=<?php echo $item['id'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach;?>
</tbody></table></div></div></main></div><script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script></body></html>
