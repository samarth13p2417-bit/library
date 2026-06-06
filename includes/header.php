<?php if(session_status()===PHP_SESSION_NONE){ session_start(); } ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Library Management System</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="navbar">
  <div class="brand">City Library</div>
  <div class="nav">
    <a href="index.php">Home</a>
    <a href="books.php">Books</a>
    <a href="notices.php">Notices</a>
    <a href="contact.php">Contact</a>
    <?php if(isset($_SESSION['member_id'])): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </div>
</div>
