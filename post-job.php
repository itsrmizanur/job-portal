<?php
require('includes/db.php');
require('includes/header.php');
require('includes/auth_check.php'); // Only logged in users

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $uid = $_SESSION['user_id'];
  $title = $conn->real_escape_string($_POST['title']);
  $company = $conn->real_escape_string($_POST['company_name']);
  $type = $conn->real_escape_string($_POST['job_type']);
  $loc = $conn->real_escape_string($_POST['location']);
  $sal = $conn->real_escape_string($_POST['salary']);
  $desc = $conn->real_escape_string($_POST['description']);
  $deadline = $conn->real_escape_string($_POST['deadline']);

  $sql = "INSERT INTO job_posts (user_id, title, company_name, job_type, location, salary, description, deadline) 
            VALUES ('$uid', '$title', '$company', '$type', '$loc', '$sal', '$desc', '$deadline')";

  if ($conn->query($sql)) {
    echo "<script>alert('Job Posted Successfully!'); window.location='dashboard.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
<div class="container">
  <div class="form-wrap">
    <h2>Post a New Job</h2>
    <form method="POST">
      <div class="form-group"><label>Job Title</label><input type="text" name="title" required></div>
      <div class="form-group"><label>Company Name</label><input type="text" name="company_name" required></div>
      <div class="form-group"><label>Job Type</label>
        <select name="job_type">
          <option>Full Time</option>
          <option>Part Time</option>
          <option>Contract</option>
        </select>
      </div>
      <div class="form-group"><label>Location</label><input type="text" name="location" required></div>
      <div class="form-group"><label>Salary (BDT)</label><input type="number" name="salary" required></div>
      <div class="form-group"><label>Deadline</label><input type="date" name="deadline" required></div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="5" required></textarea></div>
      <button type="submit" class="btn-submit">Publish Job</button>
    </form>
  </div>
</div>
<?php require('includes/footer.php'); ?>