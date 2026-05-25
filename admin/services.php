<?php
require_once '../config.php';
if (!isLoggedIn()) { header('Location: login.php'); exit; }
$db = getDB(); $message = ''; $error = '';
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM services WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]); header('Location: services.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'] ?? ''; $description = $_POST['description'] ?? ''; $icon = $_POST['icon'] ?? ''; $color_class = $_POST['color_class'] ?? 'iconbox-blue'; $status = $_POST['status'] ?? 1;
    if ($title) {
        $stmt = $db->prepare("INSERT INTO services (title, description, icon, color_class, status) VALUES (:title, :description, :icon, :color_class, :status)");
        $stmt->execute(['title'=>$title, 'description'=>$description, 'icon'=>$icon, 'color_class'=>$color_class, 'status'=>$status]);
        $message = "Service added!";
    }
}
$items = getServices();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Services - CMS</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<style>.admin-wrapper{display:flex;min-height:100vh}.admin-sidebar{width:250px;background:#2c3e50;color:white;position:fixed;height:100vh}.admin-sidebar .nav-link{color:rgba(255,255,255,0.8);padding:12px 20px;border-left:3px solid transparent}.admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{color:white;background:rgba(255,255,255,0.1);border-left-color:#667eea}.admin-content{flex:1;margin-left:250px;padding:30px;background:#f8f9fa}</style></head><body>
<div class="admin-wrapper"><aside class="admin-sidebar"><div class="brand p-3 text-center border-bottom"><h4>KreTekIn CMS</h4></div>
<nav class="nav flex-column mt-3"><a class="nav-link" href="dashboard.php">Dashboard</a><a class="nav-link" href="content.php">Content</a>
<a class="nav-link" href="portfolio.php">Portfolio</a><a class="nav-link" href="testimonials.php">Testimonials</a>
<a class="nav-link" href="skills.php">Skills</a><a class="nav-link active" href="services.php">Services</a><a class="nav-link" href="facts.php">Facts</a>
<a class="nav-link" href="messages.php">Messages</a><a class="nav-link" href="settings.php">Settings</a><a class="nav-link" href="?logout=1">Logout</a></nav></aside>
<main class="admin-content"><h2>Services Management</h2><?php if($message):?><div class="alert alert-success"><?php echo $message;?></div><?php endif;?>
<div class="card mb-4"><div class="card-header"><h5>Add Service</h5></div><div class="card-body"><form method="POST">
<div class="row"><div class="col-md-6 mb-3"><label>Title</label><input type="text" class="form-control" name="title" placeholder="e.g., Backend Development" required></div>
<div class="col-md-6 mb-3"><label>Icon Class</label><input type="text" class="form-control" name="icon" placeholder="e.g., bx bxl-dribbble"></div></div>
<div class="mb-3"><label>Description</label><textarea class="form-control" name="description" rows="2"></textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label>Color Class</label><select class="form-select" name="color_class"><option value="iconbox-blue">Blue</option><option value="iconbox-orange">Orange</option><option value="iconbox-pink">Pink</option><option value="iconbox-yellow">Yellow</option><option value="iconbox-red">Red</option><option value="iconbox-teal">Teal</option></select></div>
<div class="col-md-6 mb-3"><label>Status</label><select class="form-select" name="status"><option value="1">Active</option><option value="0">Inactive</option></select></div></div>
<button type="submit" name="add" class="btn btn-primary">Add Service</button></form></div></div>
<div class="card"><div class="card-header"><h5>Existing Services</h5></div><div class="card-body"><table class="table"><thead><tr><th>ID</th><th>Title</th><th>Description</th><th>Color</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($items as $item):?><tr><td><?php echo $item['id'];?></td><td><?php echo htmlspecialchars($item['title']);?></td>
<td><?php echo htmlspecialchars(substr($item['description']??'-',0,60));?></td><td><?php echo htmlspecialchars($item['color_class']??'-');?></td>
<td><span class="badge bg-<?php echo $item['status']?'success':'secondary';?>"><?php echo $item['status']?'Active':'Inactive';?></span></td>
<td><a href="?delete&id=<?php echo $item['id'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach;?>
</tbody></table></div></div></main></div><script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script></body></html>
