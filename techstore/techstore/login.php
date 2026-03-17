<?php
session_start();
require_once '../config/db.php';

$pdo = db();
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

$email = sanitize($_POST['email']);
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);

$user = $stmt->fetch();

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];

redirect("index.php");

}else{

$error = "Invalid email or password";

}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Login - <?php echo SITE_NAME; ?></title>
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<?php include "navbar.php"; ?>

<main class="auth-page">

<div class="auth-card">

<h2>Welcome Back</h2>
<p class="auth-sub">Login to your TechStore account</p>

<?php if($error): ?>
<p style="color:red;text-align:center;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="form-group">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary btn-block">Login</button>

</form>

<div class="auth-divider">or</div>

<p style="text-align:center;font-size:14px;">
Don't have an account?
<a href="register.php">Create one</a>
</p>

</div>

</main>

</body>
</html>