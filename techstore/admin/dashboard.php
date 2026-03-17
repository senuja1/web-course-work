<?php
require_once '../config/db.php';

requireAdminLogin();

$pdo = db();

/* Dashboard statistics */
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

/* Latest products */
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 10")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard | <?php echo SITE_NAME; ?></title>

<link rel="stylesheet" href="/TECHSTORE/css/style.css">
</head>

<body class="page-main">

<div class="admin-layout">

<!-- ================= SIDEBAR ================= -->

<div class="admin-sidebar">

<div class="sb-brand">
<div class="sb-brand-text">TechStore</div>
<div class="sb-brand-sub">Admin Panel</div>
</div>

<div class="sb-nav">

<a class="sb-link active" href="dashboard.php">Dashboard</a>
<a class="sb-link" href="add_product.php">Add Product</a>
<a class="sb-link" href="../techstore/index.php">View Site</a>
<a class="sb-link" href="logout.php">Logout</a>

</div>

</div>


<!-- ================= MAIN AREA ================= -->

<div class="admin-main">

<div class="admin-topbar">
<h2>Dashboard</h2>
</div>

<div class="admin-content">


<!-- ================= STAT CARDS ================= -->

<div class="stat-cards">

<div class="stat-card">
<div class="stat-info">
<h3><?php echo $totalProducts ?></h3>
<p>Total Products</p>
</div>
</div>

<div class="stat-card">
<div class="stat-info">
<h3><?php echo $totalOrders ?></h3>
<p>Total Orders</p>
</div>
</div>

<div class="stat-card">
<div class="stat-info">
<h3><?php echo $totalUsers ?></h3>
<p>Total Users</p>
</div>
</div>

</div>


<!-- ================= PRODUCT TABLE ================= -->

<div class="tbl-wrap">

<table class="admin-table">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Stock</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php foreach($products as $p): ?>

<tr>

<td><?php echo $p['id']; ?></td>

<td><?php echo htmlspecialchars($p['name']); ?></td>

<td><?php echo formatPrice($p['price']); ?></td>

<td><?php echo $p['stock']; ?></td>

<td>

<a class="btn btn-sm btn-primary"
href="edit_product.php?id=<?php echo $p['id']; ?>">
Edit
</a>

<a class="btn btn-sm btn-danger"
href="delete_product.php?id=<?php echo $p['id']; ?>"
onclick="return confirm('Delete this product?');">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>
</div>

</div>

</body>
</html>