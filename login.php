<?php include 'includes/header.php'; include 'includes/db.php'; include 'includes/functions.php'; $msg="";
if(isset($_POST['login'])){
$email=clean($_POST['email']);$password=$_POST['password'];
$q=mysqli_query($conn,"SELECT * FROM members WHERE email='$email' AND status='Active'");
if($u=mysqli_fetch_assoc($q)){
 if(password_verify($password,$u['password'])){$_SESSION['member_id']=$u['id'];$_SESSION['member_name']=$u['name'];header("Location: dashboard.php");exit;}
}
$msg="<div class='alert error'>Invalid login details.</div>";
}
?>
<div class="form"><h2>Member Login</h2><?php echo $msg; ?>
<form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn" name="login">Login</button></form></div>
<?php include 'includes/footer.php'; ?>
