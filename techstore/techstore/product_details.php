<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;

$pdo = db();

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);

$product = $stmt->fetch();

if(!$product){
die("Product not found");
}

/* Related products */
$rel = $pdo->prepare("SELECT * FROM products WHERE id != ? ORDER BY RAND() LIMIT 4");
$rel->execute([$id]);
$related = $rel->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

<title><?php echo $product['name']; ?> | <?php echo SITE_NAME; ?></title>

<link rel="stylesheet" href="../css/style.css">

<style>

/* ===== PRODUCT PAGE ===== */

.product-page{
padding-top:90px;
}

.product-layout{
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:start;
}

.product-gallery img{
width:100%;
border-radius:12px;
}

.thumb-row{
display:flex;
gap:10px;
margin-top:10px;
}

.thumb-row img{
width:80px;
border:1px solid #ddd;
border-radius:8px;
cursor:pointer;
}

.product-title{
font-size:2rem;
font-weight:700;
margin-bottom:10px;
}

.product-price{
font-size:1.6rem;
font-weight:700;
color:#0071e3;
margin-bottom:15px;
}

.product-stock{
margin-bottom:20px;
color:green;
font-weight:600;
}

.product-desc{
margin-bottom:25px;
line-height:1.7;
color:#555;
}

.add-cart-btn{
padding:14px 28px;
border:none;
background:#0071e3;
color:white;
border-radius:30px;
font-weight:600;
cursor:pointer;
}

.add-cart-btn:hover{
background:#0066cc;
}

/* ===== TABS ===== */

.tabs{
margin-top:60px;
}

.tab-buttons{
display:flex;
gap:20px;
border-bottom:1px solid #eee;
}

.tab-buttons button{
background:none;
border:none;
padding:12px 5px;
font-weight:600;
cursor:pointer;
}

.tab-content{
padding:25px 0;
}

/* ===== RELATED ===== */

.related{
margin-top:70px;
}

.related-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
}

.rel-card{
border:1px solid #eee;
border-radius:10px;
padding:15px;
text-align:center;
}

.rel-card img{
width:100%;
height:180px;
object-fit:contain;
}

.rel-name{
font-weight:600;
margin-top:10px;
}

.rel-price{
color:#0071e3;
font-weight:600;
margin-top:5px;
}

</style>

</head>

<body>


<?php include "navbar.php"; ?>

<div class="container product-page">

<div class="product-layout">

<!-- IMAGE GALLERY -->

<div class="product-gallery">

<img id="mainImage"
src="<?php echo getProductImage($product['image']); ?>">

<div class="thumb-row">

<img src="<?php echo getProductImage($product['image']); ?>"
onclick="changeImage(this)">

<img src="<?php echo getProductImage($product['image']); ?>"
onclick="changeImage(this)">

<img src="<?php echo getProductImage($product['image']); ?>"
onclick="changeImage(this)">

</div>

</div>

<!-- PRODUCT INFO -->

<div>

<div class="product-title">
<?php echo $product['name']; ?>
</div>

<div class="product-price">
<?php echo formatPrice($product['price']); ?>
</div>

<div class="product-stock">
In Stock (<?php echo $product['stock']; ?>)
</div>

<div class="product-desc">
<?php echo nl2br($product['description']); ?>
</div>

<form method="POST" action="cart.php">
<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

<button class="add-cart-btn">
Add to Cart
</button>

</form>

</div>

</div>


<!-- PRODUCT TABS -->

<div class="tabs">

<div class="tab-buttons">

<button onclick="showTab('desc')">Description</button>
<button onclick="showTab('spec')">Specifications</button>
<button onclick="showTab('reviews')">Reviews</button>

</div>

<div id="desc" class="tab-content">

<p>
The <?php echo $product['name']; ?> delivers powerful performance,
premium build quality, and cutting-edge technology designed
for modern users who demand speed, reliability, and advanced features.
Perfect for gaming, productivity, and entertainment.
</p>

</div>

<div id="spec" class="tab-content" style="display:none">

<ul>

<li>Premium build quality</li>
<li>High performance hardware</li>
<li>Optimized for gaming and productivity</li>
<li>Latest connectivity technology</li>
<li>Energy efficient design</li>

</ul>

</div>

<div id="reviews" class="tab-content" style="display:none">

<p>★★★★★</p>

<p>No reviews yet. Be the first to review this product.</p>

</div>

</div>


<!-- RELATED PRODUCTS -->

<div class="related">

<h2>You May Also Like</h2>

<div class="related-grid">

<?php foreach($related as $r): ?>

<div class="rel-card">

<img src="<?php echo getProductImage($r['image']); ?>">

<div class="rel-name">
<?php echo $r['name']; ?>
</div>

<div class="rel-price">
<?php echo formatPrice($r['price']); ?>
</div>

<a href="product_details.php?id=<?php echo $r['id']; ?>">
View Product
</a>

</div>

<?php endforeach; ?>

</div>

</div>

</div>


<script>

function changeImage(img){
document.getElementById("mainImage").src = img.src;
}

function showTab(tab){

document.querySelectorAll(".tab-content")
.forEach(el=>el.style.display="none");

document.getElementById(tab).style.display="block";

}

</script>

</body>
</html>