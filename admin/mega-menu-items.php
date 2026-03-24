<?php

require_once '../includes/config.php';
require_once '../includes/database.php';


/* ADD ITEM */

if(isset($_POST['add_item'])){

$stmt = db()->prepare("
INSERT INTO mega_menu_items
(menu_id,column_number,title,url,position)
VALUES(?,?,?,?,?)
");

$stmt->execute([
$_POST['menu_id'],
$_POST['column_number'],
$_POST['title'],
$_POST['url'],
$_POST['position']
]);

header("Location: mega-menu-items.php");
exit;

}


/* DELETE ITEM */

if(isset($_GET['delete'])){

$stmt = db()->prepare("DELETE FROM mega_menu_items WHERE id=?");
$stmt->execute([$_GET['delete']]);

header("Location: mega-menu-items.php");
exit;

}


/* GET MENUS */

$menus = db()->query("
SELECT * FROM mega_menus
ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);


/* GET ITEMS */

$items = db()->query("
SELECT i.*, m.title AS menu_title
FROM mega_menu_items i
JOIN mega_menus m ON m.id = i.menu_id
ORDER BY i.column_number,i.position
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>Mega Menu Items</title>

<style>

body{
font-family:Arial;
margin:40px;
background:#f5f5f5;
}

.container{
max-width:1000px;
margin:auto;
background:#fff;
padding:30px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

h2{
margin-bottom:15px;
}

input,select{
width:100%;
padding:10px;
margin-bottom:15px;
border:1px solid #ddd;
border-radius:4px;
}

button{
padding:10px 20px;
background:#000;
color:#fff;
border:none;
cursor:pointer;
border-radius:4px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:30px;
}

table th,table td{
border:1px solid #ddd;
padding:10px;
text-align:left;
}

table th{
background:#fafafa;
}

.delete{
color:red;
text-decoration:none;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">


<h2>Add Mega Menu Item</h2>

<form method="POST">

<label>Select Menu</label>

<select name="menu_id">

<?php foreach($menus as $menu): ?>

<option value="<?php echo $menu['id']; ?>">

<?php echo htmlspecialchars($menu['title']); ?>

</option>

<?php endforeach; ?>

</select>


<label>Select Column</label>

<select name="column_number">

<option value="1">Column 1</option>
<option value="2">Column 2</option>
<option value="3">Column 3</option>

</select>


<label>Title</label>

<input type="text" name="title" required>


<label>URL</label>

<input type="text" name="url" placeholder="/products.php">


<label>Position</label>

<input type="number" name="position" value="1">


<button name="add_item">Add Item</button>

</form>



<h2>Mega Menu Items</h2>

<table>

<tr>
<th>ID</th>
<th>Menu</th>
<th>Column</th>
<th>Title</th>
<th>URL</th>
<th>Position</th>
<th>Action</th>
</tr>


<?php foreach($items as $item): ?>

<tr>

<td><?php echo $item['id']; ?></td>

<td><?php echo htmlspecialchars($item['menu_title']); ?></td>

<td><?php echo $item['column_number']; ?></td>

<td><?php echo htmlspecialchars($item['title']); ?></td>

<td><?php echo htmlspecialchars($item['url']); ?></td>

<td><?php echo $item['position']; ?></td>

<td>

<a class="delete" href="?delete=<?php echo $item['id']; ?>" onclick="return confirm('Delete this item?')">

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

</table>


</div>

</body>
</html>