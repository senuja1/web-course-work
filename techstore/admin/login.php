<?php
require_once '../config/db.php';

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$username = sanitize($_POST['username']);
$password = $_POST['password'];

$pdo = db();

$stmt = $pdo->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
$stmt->execute([$username]);

$admin = $stmt->fetch();

if($admin && $password == $admin['password']){

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_name'] = $admin['username'];

redirect("dashboard.php");

}else{

$error = "Invalid login credentials";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="auth-page">

<div class="auth-card">

<h2>Admin Login</h2>

<?php if(!empty($error)): ?>
<p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label class="form-label">Username</label>
<input
class="form-control"
name="username"
placeholder="Enter admin username"
required
>
</div>

<div class="form-group">
<label class="form-label">Password</label>
<input
type="password"
class="form-control"
name="password"
placeholder="Enter password"
required
>
</div>

<button class="btn btn-primary btn-block">
Login
</button>

</form>

</div>

</body>
</html>