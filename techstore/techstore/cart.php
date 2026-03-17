<?php
require_once '../config/db.php';

if(!isLoggedIn()){
redirect("login.php");
}

$pdo = db();

$user = $_SESSION['user_id'];

$stmt = $pdo->prepare("
SELECT c.*,p.name,p.price,p.image
FROM cart c
JOIN products p ON c.product_id=p.id
WHERE c.user_id=?
");

$stmt->execute([$user]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

<title>Cart | <?php echo SITE_NAME; ?></title>
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<?php include "navbar.php"; ?>

<div class="container page-main">

<h1>Your Shopping Cart</h1>

<table class="admin-table">

<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
</tr>

<?php foreach($items as $i): ?>

<tr>

<td><?php echo $i['name']; ?></td>

<td><?php echo formatPrice($i['price']); ?></td>

<td><?php echo $i['quantity']; ?></td>

<td><?php echo formatPrice($i['price']*$i['quantity']); ?></td>

</tr>

<?php endforeach; ?>

</table>

<br>

<a class="btn btn-primary" href="checkout.php">
Proceed to Checkout
</a>

</div>

</body>
</html>