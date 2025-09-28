<?php
require('db.php');

$status_message = "Submission Failed (Invalid Request)."; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $company_name = $conn->real_escape_string($_POST['company_name']);
  $address = $conn->real_escape_string($_POST['address']);
  $post_name = $conn->real_escape_string($_POST['post_name']);
  $job_position = $conn->real_escape_string($_POST['job_position']);
  $website = $conn->real_escape_string($_POST['website']);
  $salary = $conn->real_escape_string($_POST['salary']);
  $posted_on = date('Y-m-d'); 
  $description = $conn->real_escape_string($_POST['description']);

  $sql = "INSERT INTO jobs 
        (`company_name`, `address`, `post_name`, `job_position`, `website`, `salary`, `posted_on`, `description`) 
        VALUES ('$company_name', '$address', '$post_name', '$job_position', '$website', '$salary', '$posted_on', '$description')";

  if ($conn->query($sql) === TRUE) {
    $status_message = "New Job Added Successfully!";
  } else {
    $status_message = "Error: Job NOT added! SQL Error: " . $conn->error . " | Query: " . $sql;
  }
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
  <title>Job Status</title>
</head>

<body>
  <h1><?php echo $status_message; ?></h1>
  Go Back to <a href="./index.php">Home</a>
</body>

</html>