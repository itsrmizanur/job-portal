<?php
require('db.php');

$sql = "SELECT * FROM jobs ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
  die("Error fetching jobs: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/style.css" />
  <title>ABC JOB | Browse Jobs</title>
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

  <section class="job container">
    <h3>Browse Job</h3>

    <div class="job-cards">

      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

          $formatted_date = date('d-m-Y', strtotime($row['posted_on']));

          $formatted_salary = number_format($row['salary']);
      ?>
          <div class="job-card">
            <div class="job-up">
              <h4><?php echo htmlspecialchars($row['company_name']); ?></h4>
              <h5>Posted On: <?php echo $formatted_date; ?></h5>
            </div>

            <h4><?php echo htmlspecialchars($row['post_name']); ?></h4>

            <p><?php echo htmlspecialchars($row['job_position']); ?></p>

            <div class="job-salary">
              <h4><?php echo $formatted_salary; ?> Taka / Month</h4>
            </div>

            <div class="job-details">
              <button><a href="job-details.php?id=<?php echo $row['id']; ?>">See Details</a></button>
            </div>
          </div>
      <?php
        }
      } 
      ?>

    </div>
  </section>

  <?php
  if (isset($conn)) {
    $conn->close();
  }
  ?>

  <section class="container footer">
    <p>All Rights Reserved @2025</p>
  </section>
</body>

</html>