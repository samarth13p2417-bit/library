<?php session_start(); include '../includes/db.php'; $msg="";
if(isset($_POST['login'])){
$email=mysqli_real_escape_string($conn,$_POST['email']);$password=$_POST['password'];
$q=mysqli_query($conn,"SELECT * FROM admins WHERE email='$email'");
if($a=mysqli_fetch_assoc($q)){
 if(password_verify($password,$a['password'])){$_SESSION['admin_id']=$a['id'];$_SESSION['admin_name']=$a['name'];header('Location: dashboard.php');exit;}
}
$msg="<div class='alert error'>Invalid login details.</div>";
}
?>
<!DOCTYPE html><html><head><title>Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="form"><h2>Admin Login</h2><?php echo $msg; ?>
<form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn" name="login">Login</button></form></div>
</body></html>
