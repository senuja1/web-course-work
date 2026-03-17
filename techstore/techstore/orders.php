<?php
require_once '../config/db.php';

if(!isLoggedIn()){
redirect("login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container page-main">

<h1>My Orders</h1>

<p>Your orders will appear here after checkout.</p>

</div>

</body>
</html>