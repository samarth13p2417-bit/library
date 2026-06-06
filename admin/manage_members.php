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

<h1>Manage Members</h1>
<?php if(isset($_GET['delete'])) mysqli_query($conn,"DELETE FROM members WHERE id=".(int)$_GET['delete']); ?>
<table class="table"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Action</th></tr>
<?php $q=mysqli_query($conn,"SELECT * FROM members ORDER BY id DESC"); while($r=mysqli_fetch_assoc($q)): ?>
<tr><td><?php echo $r['name']; ?></td><td><?php echo $r['email']; ?></td><td><?php echo $r['phone']; ?></td><td><?php echo $r['status']; ?></td><td><a class="btn" href="?delete=<?php echo $r['id']; ?>">Delete</a></td></tr>
<?php endwhile; ?></table>
</div></body></html>
