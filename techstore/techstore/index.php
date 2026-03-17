<?php
session_start();
require_once '../config/db.php';

$featured = getFeaturedProducts(8);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo SITE_NAME; ?></title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>


<!-- HERO -->
<section class="hero">
<div class="container hero-grid">

<div>
<span class="hero-label">TechStore</span>
<h1>Next Generation <span>Technology</span></h1>

<p>
Explore the latest smartphones, laptops, gaming gear,
and smart devices.
</p>

<div class="hero-actions">
<a href="products.php" class="btn btn-primary">Shop Now</a>
</div>

</div>

</div>
</section>


<!-- FEATURED PRODUCTS -->
<section class="section">

<div class="container">

<div class="section-header">
<span class="section-label">Store</span>
<h2>Featured Products</h2>
</div>

<div class="products-grid">

<?php foreach($featured as $product): ?>

<div class="product-card">

<div class="product-img-wrap">

<img src="<?php echo getProductImage($product['image']); ?>">

<?php echo getBadge($product); ?>

</div>

<div class="product-info">

<div class="product-brand">
<?php echo $product['category_name']; ?>
</div>

<div class="product-name">
<?php echo $product['name']; ?>
</div>

<div class="product-price">

<span class="price-now">
<?php echo formatPrice($product['price']); ?>
</span>

</div>

<a class="btn btn-primary btn-sm"
href="product_details.php?id=<?php echo $product['id']; ?>">
View
</a>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</section>


<footer class="footer">
<div class="container">
<p>© 2026 TechStore.lk</p>
</div>
</footer>

</body>
</html>