<?php include 'includes/header.php'; include 'includes/db.php'; include 'includes/functions.php'; member_required(); $mid=$_SESSION['member_id']; ?>
<div class="container"><h2>My Borrowed Books</h2>
<table class="table"><tr><th>Book</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Fine</th></tr>
<?php $q=mysqli_query($conn,"SELECT ib.*,b.title FROM issued_books ib JOIN books b ON ib.book_id=b.id WHERE ib.member_id=$mid ORDER BY ib.id DESC"); while($r=mysqli_fetch_assoc($q)): ?>
<tr><td><?php echo $r['title']; ?></td><td><?php echo $r['issue_date']; ?></td><td><?php echo $r['due_date']; ?></td><td><?php echo $r['return_date']?:'-'; ?></td><td><span class="badge"><?php echo $r['status']; ?></span></td><td>₹<?php echo $r['fine']; ?></td></tr>
<?php endwhile; ?></table>
</div><?php include 'includes/footer.php'; ?>
