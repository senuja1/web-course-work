<?php
session_start();
require_once '../config/db.php';

$pdo = db();

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if(!$name || !$email || !$password){
$error = "Please fill all fields";
}

elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
$error = "Invalid email address";
}

elseif($password !== $confirm){
$error = "Passwords do not match";
}

elseif(strlen($password) < 6){
$error = "Password must be at least 6 characters";
}

else{

$stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);

if($stmt->fetch()){
$error = "Email already registered";
}

else{

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->execute([$name,$email,$hash]);

$success = "Account created successfully! You can login now.";

}

}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Create Account</title>

<link rel="stylesheet" href="../css/style.css">

<style>

.password-strength{
font-size:12px;
margin-top:4px;
}

.strength-weak{color:red;}
.strength-medium{color:orange;}
.strength-strong{color:green;}

.eye{
cursor:pointer;
position:absolute;
right:12px;
top:38px;
font-size:14px;
color:#666;
}

.input-wrap{
position:relative;
}

</style>

</head>

<body>

<?php include "navbar.php"; ?>

<main class="auth-page">

<div class="auth-card">

<h2>Create Account</h2>
<p class="auth-sub">Register your TechStore account</p>

<?php if($error): ?>
<div class="flash flash-error"><?php echo $error; ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="flash flash-success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="form-group input-wrap">

<label class="form-label">Password</label>

<input type="password" id="password" name="password" class="form-control" required>

<span class="eye" onclick="togglePassword()">👁</span>

<div id="strength" class="password-strength"></div>

</div>

<div class="form-group">

<label class="form-label">Confirm Password</label>
<input type="password" name="confirm_password" class="form-control" required>

</div>

<button class="btn btn-primary btn-block">Register</button>

</form>

<div class="auth-divider">or</div>

<div class="auth-link">
Already have an account?
<a href="login.php">Login</a>
</div>

</div>

</main>

<script>

const password = document.getElementById("password");
const strength = document.getElementById("strength");

password.addEventListener("input",function(){

let val = password.value;

if(val.length < 6){
strength.textContent = "Weak password";
strength.className = "password-strength strength-weak";
}

else if(val.length < 10){
strength.textContent = "Medium password";
strength.className = "password-strength strength-medium";
}

else{
strength.textContent = "Strong password";
strength.className = "password-strength strength-strong";
}

});

function togglePassword(){

const field = document.getElementById("password");

if(field.type === "password"){
field.type = "text";
}else{
field.type = "password";
}

}

</script>

</body>
</html>