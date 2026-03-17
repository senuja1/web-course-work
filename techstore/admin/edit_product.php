<?php
session_start();
require_once '../config/db.php';

requireAdminLogin();

$pdo = db();

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if($_SERVER['REQUEST_METHOD']=="POST"){

$name=$_POST['name'];
$price=$_POST['price'];
$stock=$_POST['stock'];
$description=$_POST['description'];

$stmt=$pdo->prepare("UPDATE products SET name=?,price=?,stock=?,description=? WHERE id=?");

$stmt->execute([$name,$price,$stock,$description,$id]);

redirect("dashboard.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="admin-content">

<h1>Edit Product</h1>

<form method="POST">

<input class="form-control" name="name" value="<?php echo $product['name'] ?>">

<br>

<input class="form-control" name="price" value="<?php echo $product['price'] ?>">

<br>

<input class="form-control" name="stock" value="<?php echo $product['stock'] ?>">

<br>

<textarea class="form-control" name="description">
<?php echo $product['description'] ?>
</textarea>

<br>

<button class="btn btn-primary">
Update
</button>

</form>

</div>

</body>
</html>