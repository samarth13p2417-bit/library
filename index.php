<?php include 'includes/header.php'; include 'includes/db.php'; ?>
<section class="hero">
  <div>
    <h1>Manage Reading Easily</h1>
    <p>Search books, request issues, view borrowed books, track due dates, check fines, and receive library notices from one simple portal.</p>
    <a class="btn" href="books.php">Browse Books</a>
    <a class="btn secondary" href="register.php">Join Library</a>
  </div>
</section>
<div class="container">
<h2>Library Features</h2>
<div class="grid">
<div class="card"><img src="assets/images/books.svg"><h3>Book Catalogue</h3><p>Browse books by title, author, category, and availability.</p></div>
<div class="card"><img src="assets/images/issue.svg"><h3>Issue Tracking</h3><p>Members can view borrowed books and due dates.</p></div>
<div class="card"><img src="assets/images/fine.svg"><h3>Fine Records</h3><p>Late return fines are calculated and shown clearly.</p></div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
