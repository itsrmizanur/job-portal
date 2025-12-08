<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lok Lagbe</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav class="navbar">
    <div class="container nav-flex">
      <a href="index.php" class="logo">Lok Lagbe</a>

      <div class="hamburger" onclick="toggleMenu()">
        &#9776;
      </div>

      <div class="menu" id="navMenu">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="jobs.php">Browse Jobs</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="post-job.php">Post Job</a></li>
            <li><a href="dashboard.php">My Dashboard</a></li>
            <li><a href="logout.php" style="color:red;">Logout</a></li>
          <?php else: ?>
            <li><a href="login.php" class="btn-nav">Login</a></li>
            <li><a href="register.php">Sign Up</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <script>
    function toggleMenu() {
      var menu = document.getElementById("navMenu");
      menu.classList.toggle("active");
    }
  </script>