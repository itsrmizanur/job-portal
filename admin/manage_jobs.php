<?php
session_start();
require('../includes/db.php');

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

if (isset($_GET['delete_id'])) {
  $id = (int)$_GET['delete_id'];
  $delete_sql = "DELETE FROM job_posts WHERE id=$id";
  if ($conn->query($delete_sql)) {
    echo "<script>alert('Job Deleted!'); window.location='manage_jobs.php';</script>";
  } else {
    echo "<script>alert('Delete Failed: " . $conn->error . "');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Manage Jobs</title>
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

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      margin-top: 20px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    th,
    td {
      padding: 15px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    th {
      background: #f8f9fa;
    }

    .btn-delete {
      background: #e74c3c;
      color: white;
      padding: 5px 10px;
      border-radius: 4px;
      text-decoration: none;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2 style="color:white; text-align:center; margin-bottom:30px;">Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_jobs.php" style="background:#34495e;">Manage Jobs</a>
    <a href="view_contacts.php">Contact Messages</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="content">
    <h1>All Posted Jobs</h1>

    <?php
    $sql = "SELECT * FROM job_posts ORDER BY id DESC";
    $result = $conn->query($sql);

    if (!$result) {
      die("<h3 style='color:red'>Database Error: " . $conn->error . "</h3>");
    }
    ?>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Job Title</th>
          <th>Company</th>
          <th>Posted On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()):
        ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['title']); ?></td>
              <td><?php echo htmlspecialchars($row['company_name']); ?></td>
              <td><?php echo $row['posted_at']; ?></td>
              <td>
                <a href="?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
              </td>
            </tr>
        <?php
          endwhile;
        } else {
          echo "<tr><td colspan='5'>No jobs found in the database.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

</body>

</html>