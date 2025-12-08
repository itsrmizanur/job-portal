<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Admin Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      font-family: sans-serif;
      box-sizing: border-box;
    }

    .sidebar {
      width: 250px;
      background: #2c3e50;
      height: 100vh;
      position: fixed;
      color: white;
      padding: 20px;
    }

    .sidebar h2 {
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 15px;
      border-bottom: 1px solid #34495e;
    }

    .sidebar a:hover {
      background: #34495e;
    }

    .content {
      margin-left: 250px;
      padding: 40px;
      background: #f4f6f8;
      min-height: 100vh;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .card h3 {
      font-size: 2rem;
      color: #2980b9;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2>Lok Lagbe Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_jobs.php">Manage Jobs</a>
    <a href="view_contacts.php">Contact Messages</a>
    <a href="../index.php" target="_blank">View Website</a>
    <a href="logout.php" style="color: #e74c3c;">Logout</a>
  </div>

  <div class="content">
    <h1>Dashboard Overview</h1>
    <br>
    <div class="card-grid">
      <div class="card">
        <h3>Welcome</h3>
        <p>Admin</p>
      </div>
      <div class="card">
        <h3>Manage</h3>
        <p>Jobs & Applications</p>
      </div>
      <div class="card">
        <h3>Support</h3>
        <p>Check Messages</p>
      </div>
    </div>
  </div>

</body>

</html>