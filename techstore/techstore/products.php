<?php
session_start();
require_once '../config/db.php';

$pdo = db();

$stmt = $pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products - <?php echo SITE_NAME; ?></title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<!-- MAIN CONTENT -->
<main class="page-main">

<section class="page-section">

<div class="container">

<div class="section-header">
<h1>All Products</h1>
<p class="text-muted">Browse the latest technology available at TechStore.lk</p>
</div>


<div class="products-grid">

<?php foreach($products as $p): ?>

<div class="product-card">

<div class="product-img-wrap">

<?php echo getBadge($p); ?>

<img src="/TECHSTORE/uploads/products/<?php echo $p['image'] ? $p['image'] : 'default.jpg'; ?>">


</div>


<div class="product-info">

<div class="product-name">
<?php echo htmlspecialchars($p['name']); ?>
</div>

<div class="product-price">

<?php if($p['sale_price']): ?>

<span class="price-now price-sale">
<?php echo formatPrice($p['sale_price']); ?>
</span>

<span class="price-was">
<?php echo formatPrice($p['price']); ?>
</span>

<?php else: ?>

<span class="price-now">
<?php echo formatPrice($p['price']); ?>
</span>

<?php endif; ?>

</div>


<a class="btn btn-primary btn-sm"
href="product_details.php?id=<?php echo $p['id']; ?>">
View Product
</a>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</section>

</main>

</body>
</html>