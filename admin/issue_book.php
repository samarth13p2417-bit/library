<?php session_start(); include '../includes/db.php'; include '../includes/functions.php'; admin_required(); ?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Admin Panel</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar">
<h2>Admin Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="manage_books.php">Books</a>
<a href="manage_members.php">Members</a>
<a href="issue_book.php">Issue Book</a>
<a href="return_book.php">Return Book</a>
<a href="issued_books.php">Issued Records</a>
<a href="messages.php">Messages</a>
<a href="reports.php">Reports</a>
<a href="logout.php">Logout</a>
</div><div class="main">

<h1>Issue Book</h1>
<?php $msg="";
if(isset($_POST['issue'])){
$member_id=(int)$_POST['member_id'];$book_id=(int)$_POST['book_id'];$issue_date=$_POST['issue_date'];$due_date=$_POST['due_date'];
$b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT available_copies FROM books WHERE id=$book_id"));
if($b && $b['available_copies']>0){
mysqli_query($conn,"INSERT INTO issued_books(member_id,book_id,issue_date,due_date,status,fine) VALUES($member_id,$book_id,'$issue_date','$due_date','Issued',0)");
mysqli_query($conn,"UPDATE books SET available_copies=available_copies-1 WHERE id=$book_id");
$msg="<div class='alert success'>Book issued successfully.</div>";
}else{$msg="<div class='alert error'>Book not available.</div>";}
}
?>
<?php echo $msg; ?>
<div class="card"><form method="post">
<label>Member</label><select name="member_id"><?php $m=mysqli_query($conn,"SELECT * FROM members WHERE status='Active'"); while($x=mysqli_fetch_assoc($m)): ?><option value="<?php echo $x['id']; ?>"><?php echo $x['name']; ?> - <?php echo $x['email']; ?></option><?php endwhile; ?></select>
<label>Book</label><select name="book_id"><?php $b=mysqli_query($conn,"SELECT * FROM books WHERE available_copies>0"); while($x=mysqli_fetch_assoc($b)): ?><option value="<?php echo $x['id']; ?>"><?php echo $x['title']; ?> (<?php echo $x['available_copies']; ?> available)</option><?php endwhile; ?></select>
<label>Issue Date</label><input type="date" name="issue_date" required>
<label>Due Date</label><input type="date" name="due_date" required>
<button class="btn" name="issue">Issue Book</button></form></div>
</div></body></html>
