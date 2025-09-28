<?php
require('db.php');

$sql = "SELECT id, company_name, post_name, job_position, salary, posted_on FROM jobs ORDER BY id DESC LIMIT 9";
$result = $conn->query($sql);

$job_cards_html = "";
if ($result) {
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

      $formatted_date = date('d-m-Y', strtotime($row['posted_on']));
      $formatted_salary = number_format($row['salary']);

      $job_cards_html .= '
            <div class="job-card">
                <div class="job-up">
                    <h4>' . htmlspecialchars($row['company_name']) . '</h4>
                    <h5>Posted On: ' . $formatted_date . '</h5>
                </div>
                <h4>' . htmlspecialchars($row['post_name']) . '</h4>
                <p>' . htmlspecialchars($row['job_position']) . '</p>
                <div class="job-salary">
                    <h4>' . $formatted_salary . ' Taka / Month</h4>
                    </div>
                <div class="job-details">
                    <button><a href="job-details.php?id=' . $row['id'] . '">See Details</a></button>
                </div>
            </div>';
    }
  } else {
    $job_cards_html = "<p style='text-align: center; grid-column: 1 / -1; padding: 20px 0;'>No jobs posted yet. Be the first!</p>";
  }
} else {
  $job_cards_html = "<p style='color: red; text-align: center; grid-column: 1 / -1; padding: 20px 0;'>Database Error: " . $conn->error . "</p>";
}

if (isset($conn)) {
  $conn->close();
}
