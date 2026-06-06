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

<h1>Return Book</h1>
<?php
if(isset($_GET['return'])){
$id=(int)$_GET['return'];
$r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM issued_books WHERE id=$id"));
$return_date=date('Y-m-d');
$fine=fine_amount($r['due_date'],$return_date);
mysqli_query($conn,"UPDATE issued_books SET return_date='$return_date',fine=$fine,status='Returned' WHERE id=$id");
mysqli_query($conn,"UPDATE books SET available_copies=available_copies+1 WHERE id=".$r['book_id']);
}
?>
<table class="table"><tr><th>Member</th><th>Book</th><th>Due Date</th><th>Action</th></tr>
<?php $q=mysqli_query($conn,"SELECT ib.*,m.name,b.title FROM issued_books ib JOIN members m ON ib.member_id=m.id JOIN books b ON ib.book_id=b.id WHERE ib.status='Issued' ORDER BY ib.id DESC"); while($r=mysqli_fetch_assoc($q)): ?>
<tr><td><?php echo $r['name']; ?></td><td><?php echo $r['title']; ?></td><td><?php echo $r['due_date']; ?></td><td><a class="btn" href="?return=<?php echo $r['id']; ?>">Return</a></td></tr>
<?php endwhile; ?></table>
</div></body></html>
