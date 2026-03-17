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

$total = 0;

foreach($items as $i){
$total += $i['price'] * $i['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Checkout | <?php echo SITE_NAME; ?></title>
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container page-main">

<h1>Checkout</h1>

<h2>Order Summary</h2>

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

<td><?php echo formatPrice($i['price'] * $i['quantity']); ?></td>

</tr>

<?php endforeach; ?>

<tr>
<td colspan="3"><strong>Grand Total</strong></td>
<td><strong><?php echo formatPrice($total); ?></strong></td>
</tr>

</table>

<br>

<h2>Shipping Details</h2>

<form class="card" style="padding:30px; max-width:600px;">

<label>Full Name</label>
<input class="form-control" required>

<label>Email</label>
<input class="form-control" required>

<label>Phone</label>
<input class="form-control" required>

<label>Address</label>
<textarea class="form-control" required></textarea>

<label>Payment Method</label>

<select class="form-control">

<option>Cash on Delivery</option>
<option>Credit Card</option>
<option>Bank Transfer</option>

</select>

<br>

<button class="btn btn-primary">
Place Order
</button>

</form>

</div>

</body>
</html>