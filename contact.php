<?php include 'includes/header.php'; include 'includes/db.php'; include 'includes/functions.php'; $msg="";
if(isset($_POST['send'])){$name=clean($_POST['name']);$email=clean($_POST['email']);$message=clean($_POST['message']);mysqli_query($conn,"INSERT INTO messages(name,email,message) VALUES('$name','$email','$message')");$msg="<div class='alert success'>Message sent.</div>";}
?>
<div class="form"><h2>Contact Library</h2><?php echo $msg; ?>
<form method="post"><label>Name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Message</label><textarea name="message" required></textarea><button class="btn" name="send">Send</button></form></div>
<?php include 'includes/footer.php'; ?>
