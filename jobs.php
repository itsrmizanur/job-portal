<?php
require('db.php');

$search_query = "";
$location_query = "";
$sql = "SELECT * FROM jobs WHERE 1=1";

if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
  $keyword = $conn->real_escape_string($_GET['keyword']);
  $sql .= " AND post_name LIKE '%$keyword%'";
  $search_query = $_GET['keyword'];
}

if (isset($_GET['location']) && !empty($_GET['location'])) {
  $location = $conn->real_escape_string($_GET['location']);
  $sql .= " AND address LIKE '%$location%'";
  $location_query = $_GET['location'];
}

$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/style.css" />
  <title>Lok Lagbe | Browse Jobs</title>
</head>

<body>
  <section class="container">
    <div class="navbar">
      <div class="logo">Lok Lagbe </div>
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

    <section class="container search-bar">
      <form action="jobs.php" method="GET" style="flex-direction: row; background: none; gap: 10px;">
        <input type="text" name="keyword" placeholder="Job Title (e.g., Web Developer)" value="<?php echo htmlspecialchars($search_query); ?>">
        <input type="text" name="location" placeholder="Location (e.g., Dhaka)" value="<?php echo htmlspecialchars($location_query); ?>">
        <button type="submit" class="btn">Search</button>
      </form>
    </section>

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