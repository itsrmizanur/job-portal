<?php
require('db.php');

$job = null;
$job_id = null;
$error_message = "";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

  $job_id = $conn->real_escape_string($_GET['id']);

  $sql = "SELECT * FROM jobs WHERE id = '$job_id'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $job = $result->fetch_assoc();

    $formatted_date = date('d-m-Y', strtotime($job['posted_on']));
    $formatted_salary = number_format($job['salary']);
  } else {
    $error_message = "Error: Job not found or invalid ID.";
  }
} else {
  $error_message = "Error: No job ID provided.";
}

if (isset($conn)) {
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/style.css" />
  <title>ABC JOB | Job Details</title>

</head>

<body>
  <section class="container">
    <div class="navbar">
      <div class="logo">ABC JOB PORTAL</div>
      <div class="menu">
        <ul>
          <li><a href="./index.php">Home</a></li>
          <li><a href="./jobs.php">Browse Job</a></li>
          <li><a href="./post-job.php">Post Job</a></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="container details-container">
    <div class="details-header">
      <h1><?php echo htmlspecialchars($job['post_name']); ?></h1>
      <p>Company: <strong><?php echo htmlspecialchars($job['company_name']); ?></strong></p>

      <div class="details-meta">
        <span>Posted On: <?php echo $formatted_date; ?></span>
      </div>
    </div>

    <div class="job-info">
      <p><strong>Salary:</strong> <?php echo $formatted_salary; ?> Taka / Month</p>
      <p><strong>Position:</strong> <?php echo htmlspecialchars($job['job_position']); ?></p>
      <p><strong>Website:</strong> <a href="<?php echo htmlspecialchars($job['website']); ?>" target="_blank"><?php echo htmlspecialchars($job['website']); ?></a></p>
    </div>

    <div class="details-description">
      <h2>Job Description</h2>
      <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
    </div>


  </section>

  <section class="container footer">
    <p>All Rights Reserved @2025</p>
  </section>
</body>

</html>