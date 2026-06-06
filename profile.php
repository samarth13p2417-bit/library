<?php include 'includes/header.php'; include 'includes/db.php'; include 'includes/functions.php'; member_required(); $mid=$_SESSION['member_id']; $msg="";
if(isset($_POST['update'])){$name=clean($_POST['name']);$phone=clean($_POST['phone']);$address=clean($_POST['address']);mysqli_query($conn,"UPDATE members SET name='$name',phone='$phone',address='$address' WHERE id=$mid");$_SESSION['member_name']=$name;$msg="<div class='alert success'>Profile updated.</div>";}
$u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM members WHERE id=$mid"));
?>
<div class="form"><h2>Profile</h2><?php echo $msg; ?>
<form method="post"><label>Name</label><input name="name" value="<?php echo $u['name']; ?>"><label>Phone</label><input name="phone" value="<?php echo $u['phone']; ?>"><label>Address</label><textarea name="address"><?php echo $u['address']; ?></textarea><button class="btn" name="update">Update</button></form></div>
<?php include 'includes/footer.php'; ?>
