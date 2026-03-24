<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Mega Menu Manager';
$currentPage = 'mega_menu';

$success = '';
$error = '';

/* ADD ITEM */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {

    try {

        db()->prepare("
        INSERT INTO mega_menu_items
        (column_number,title,url,position)
        VALUES (?,?,?,?)
        ")->execute([
            $_POST['column_number'],
            $_POST['title'],
            $_POST['url'],
            $_POST['position']
        ]);

        $success = "Menu item added";

    } catch(Exception $e){
        $error = "Failed to add item";
    }
}


/* DELETE */

if(isset($_GET['delete'])){

    db()->prepare("DELETE FROM mega_menu_items WHERE id=?")
        ->execute([$_GET['delete']]);

    header("Location: mega-menu.php");
    exit;
}


/* GET ITEMS */

$items = db()->query("
SELECT *
FROM mega_menu_items
ORDER BY column_number,position
")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/views/layouts/header.php';
?>

<div class="admin-header">
    <h1>Mega Menu Manager</h1>
</div>

<?php if ($success): ?>
<div class="badge badge-success" style="margin-bottom:20px;display:block;">
<?php echo $success ?>
</div>
<?php endif ?>

<?php if ($error): ?>
<div class="badge badge-danger" style="margin-bottom:20px;display:block;">
<?php echo $error ?>
</div>
<?php endif ?>



<div class="admin-card">

<h3>Add Mega Menu Item</h3>

<form method="POST">

<input type="hidden" name="add_item" value="1">

<div class="form-grid">

<div class="form-group">
<label>Column</label>
<select name="column_number" class="form-control">

<option value="1">Column 1</option>
<option value="2">Column 2</option>
<option value="3">Column 3</option>

</select>
</div>

<div class="form-group">
<label>Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="form-group">
<label>URL</label>
<input type="text" name="url" class="form-control" placeholder="/products.php">
</div>

<div class="form-group">
<label>Position</label>
<input type="number" name="position" class="form-control" value="1">
</div>

</div>

<button type="submit" class="btn btn-primary" style="margin-top:20px;">
Add Item
</button>

</form>

</div>



<div class="admin-card" style="padding:0;overflow:hidden;">

<table class="admin-table">

<thead>
<tr>
<th>ID</th>
<th>Column</th>
<th>Title</th>
<th>URL</th>
<th>Position</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($items as $item): ?>

<tr>

<td><?php echo $item['id'] ?></td>

<td>Column <?php echo $item['column_number'] ?></td>

<td><?php echo htmlspecialchars($item['title']) ?></td>

<td><?php echo htmlspecialchars($item['url']) ?></td>

<td><?php echo $item['position'] ?></td>

<td>

<a href="mega-menu-edit.php?id=<?php echo $item['id'] ?>"
style="color:var(--primary-gold);font-weight:600;margin-right:15px;text-decoration:none;">
EDIT
</a>

<a href="?delete=<?php echo $item['id'] ?>"
onclick="return confirm('Delete this item?')"
style="color:#c62828;font-weight:600;text-decoration:none;">
DELETE
</a>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

</div>


<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>