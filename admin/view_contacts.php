<?php
session_start();
require('../includes/db.php');
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Contact Messages</title>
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

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 15px;
      border-bottom: 1px solid #34495e;
    }

    .content {
      margin-left: 250px;
      padding: 40px;
    }

    .msg-card {
      background: white;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      border-left: 5px solid #2980b9;
    }

    .msg-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      color: #666;
      font-size: 0.9rem;
    }

    h3 {
      margin-bottom: 10px;
      color: #2c3e50;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2 style="color:white; text-align:center; margin-bottom:30px;">Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_jobs.php">Manage Jobs</a>
    <a href="view_contacts.php" style="background:#34495e;">Contact Messages</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="content">
    <h1>Contact Support Messages</h1>
    <br>
    <?php
    $result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
    if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
    ?>
        <div class="msg-card">
          <div class="msg-header">
            <span>From: <strong><?php echo htmlspecialchars($row['name']); ?></strong> (<?php echo htmlspecialchars($row['email']); ?>)</span>
            <span><?php echo $row['created_at']; ?></span>
          </div>
          <h3><?php echo htmlspecialchars($row['subject']); ?></h3>
          <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
        </div>
      <?php endwhile;
    else: ?>
      <p>No messages yet.</p>
    <?php endif; ?>
  </div>

</body>

</html>