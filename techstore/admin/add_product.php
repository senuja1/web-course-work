<?php
session_start();
require_once '../config/db.php';

requireAdminLogin();

$pdo = db();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$name = sanitize($_POST['name']);
$price = sanitize($_POST['price']);
$stock = sanitize($_POST['stock']);
$description = sanitize($_POST['description']);

$imageName = '';

/* IMAGE UPLOAD */
if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

$targetDir = "../uploads/products/";

$imageName = time() . "_" . basename($_FILES["image"]["name"]);

$targetFile = $targetDir . $imageName;

move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

}

/* INSERT PRODUCT */

$stmt = $pdo->prepare("
INSERT INTO products (name,price,stock,description,image,is_active,created_at)
VALUES (?,?,?,?,?,1,NOW())
");

$stmt->execute([$name,$price,$stock,$description,$imageName]);

redirect("dashboard.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Product</title>
<link rel="stylesheet" href="../css/style.css">

</head>

<body class="page-main">

<div class="container">

<h1>Add Product</h1>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Product Name</label>
<input class="form-control" name="name" required>
</div>

<div class="form-group">
<label>Price</label>
<input class="form-control" name="price" required>
</div>

<div class="form-group">
<label>Stock</label>
<input class="form-control" name="stock" required>
</div>

<div class="form-group">
<label>Description</label>
<textarea class="form-control" name="description" rows="5"></textarea>
</div>

<div class="form-group">
<label>Product Image</label>
<input type="file" name="image">
</div>

<button class="btn btn-primary">
Add Product
</button>

</form>

</div>

</body>
</html>