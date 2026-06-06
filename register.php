<?php include 'includes/header.php'; include 'includes/db.php'; include 'includes/functions.php'; $msg="";
if(isset($_POST['register'])){
$name=clean($_POST['name']);$email=clean($_POST['email']);$phone=clean($_POST['phone']);$address=clean($_POST['address']);$password=password_hash($_POST['password'], PASSWORD_DEFAULT);
$check=mysqli_query($conn,"SELECT id FROM members WHERE email='$email'");
if(mysqli_num_rows($check)>0){$msg="<div class='alert error'>Email already registered.</div>";}
else{mysqli_query($conn,"INSERT INTO members(name,email,phone,address,password,status) VALUES('$name','$email','$phone','$address','$password','Active')");$msg="<div class='alert success'>Registration successful. Please login.</div>";}
}
?>
<div class="form"><h2>Member Register</h2><?php echo $msg; ?>
<form method="post">
<label>Name</label><input name="name" required>
<label>Email</label><input type="email" name="email" required>
<label>Phone</label><input name="phone" required>
<label>Address</label><textarea name="address" required></textarea>
<label>Password</label><input type="password" name="password" required>
<button class="btn" name="register">Register</button>
</form></div>
<?php include 'includes/footer.php'; ?>
