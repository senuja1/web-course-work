<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About TechStore.lk</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.about-hero{
padding-top:120px;
padding-bottom:80px;
}

.about-hero-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
}

.about-hero h1{
font-size:44px;
margin-bottom:16px;
}

.about-hero p{
color:#6e6e73;
line-height:1.6;
}

.about-img{
width:100%;
border-radius:14px;
box-shadow:0 20px 50px rgba(0,0,0,.15);
}

.about-section{
margin-top:60px;
}

.about-features{
margin-top:50px;
display:grid;
grid-template-columns:repeat(4,1fr);
gap:30px;
}

.feature{
background:white;
padding:30px;
border-radius:12px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,.08);
transition:.3s;
}

.feature:hover{
transform:translateY(-6px);
box-shadow:0 20px 40px rgba(0,0,0,.15);
}

.feature-icon{
font-size:34px;
margin-bottom:10px;
}

.info-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:40px;
margin-top:50px;
}

.info-card{
background:white;
padding:35px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
}

@media(max-width:900px){

.about-hero-grid{
grid-template-columns:1fr;
}

.about-features{
grid-template-columns:1fr 1fr;
}

.info-grid{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<?php include "navbar.php"; ?>


<!-- HERO -->

<section class="about-hero">

<div class="container about-hero-grid">

<div>

<h1>About TechStore</h1>

<p>
TechStore.lk is a modern online technology store in Sri Lanka dedicated
to delivering the latest gadgets, laptops, smartphones, and accessories
with trusted service and competitive prices.
</p>

<p>
Our platform was built to make technology accessible to everyone —
from students and gamers to professionals and businesses.
</p>

</div>

<div>

<img
class="about-img"
src="https://images.unsplash.com/photo-1518770660439-4636190af475"
alt="Technology">

</div>

</div>

</section>


<!-- FEATURES -->

<section class="section">

<div class="container">

<h2 style="text-align:center;margin-bottom:50px;">Why Choose TechStore</h2>

<div class="about-features">

<div class="feature">
<div class="feature-icon">💻</div>
<h3>Premium Technology</h3>
<p>Latest laptops, smartphones and accessories from trusted brands.</p>
</div>

<div class="feature">
<div class="feature-icon">💰</div>
<h3>Best Value</h3>
<p>Competitive pricing with regular discounts and special offers.</p>
</div>

<div class="feature">
<div class="feature-icon">🔒</div>
<h3>Secure Shopping</h3>
<p>Safe payments and reliable checkout systems.</p>
</div>

<div class="feature">
<div class="feature-icon">🚚</div>
<h3>Fast Delivery</h3>
<p>Island-wide delivery across Sri Lanka.</p>
</div>

</div>

</div>

</section>


<!-- MORE INFO -->

<section class="section">

<div class="container">

<div class="info-grid">

<div class="info-card">

<h3>Our Mission</h3>

<p>
Our mission is to provide customers with reliable, high-quality
technology products while delivering an excellent online shopping
experience. We aim to make modern technology accessible and affordable
for individuals, students, and businesses across Sri Lanka.
</p>

</div>

<div class="info-card">

<h3>Our Vision</h3>

<p>
TechStore.lk aims to become one of the most trusted online technology
stores in Sri Lanka by continuously improving our platform,
expanding product availability, and delivering exceptional
customer service.
</p>

</div>

</div>

</div>

</section>


</body>
</html>