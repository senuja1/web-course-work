<?php
require_once('../config/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Contact | <?php echo SITE_NAME; ?></title>

<link rel="stylesheet" href="../css/style.css">

</head>

<?php include "navbar.php"; ?>

<main class="page-main">

<section class="page-section">

<div class="container">

<div class="card contact-box">

<h1>Contact Us</h1>

<p class="text-muted mb-4">
If you have any questions about products, orders, or support, feel free to contact us.
</p>


<div class="contact-grid">


<!-- STORE INFO -->

<div class="store-info">

<h3>Store Information</h3>

<p><strong>TechStore.lk</strong></p>
<p>Negombo, Sri Lanka</p>

<p>📞 Phone: +94 77 123 4567</p>
<p>📧 Email: support@techstore.lk</p>
<p>🕒 Open: Monday – Saturday</p>

</div>


<!-- CONTACT FORM -->

<div>

<form class="contact-form">

<div class="form-group">
<input type="text" class="form-control" placeholder="Your Name" required>
</div>

<div class="form-group">
<input type="email" class="form-control" placeholder="Email Address" required>
</div>

<div class="form-group">
<textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
</div>

<button class="btn btn-primary">Send Message</button>

</form>

</div>


</div>
</div>

</div>

</section>

</main>

</body>
</html>