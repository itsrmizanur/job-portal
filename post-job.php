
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
  <section class="container job-post">
    <h3>Post New Job Opening</h3>
    <form action="./submit.php" method="post">
      <div>
        <!-- name  -->
        <label for="company_name">Company Name:</label><br>
        <input required type="text" id="company_name" name="company_name" placeholder="ABC Development Company Ltd.">
      </div>

      <!-- address  -->
      <div>
        <label for="address">Address:</label><br>
        <input required type="text" id="address" name="address" placeholder="House: 1, Road: 2, Abc City, Abc Counter">
      </div>

      <!-- post_name  -->
      <div>
        <label for="post_name">Job Post Title:</label><br>
        <input required type="text" id="post_name" name="post_name" placeholder="Web Developer / Digital Marketer / SEO Specialist">
      </div>
      <!-- job_position  -->
      <div>
        <label for="job_position">Job Position:</label><br>
        <input required type="text" id="job_position" name="job_position" placeholder="Internship / Full-Time / Part-Time">
      </div>
      <!-- website  -->
      <div>
        <label for="website">Website:</label><br>
        <input required type="text" id="website" name="website" placeholder="www.abcompany.com">
      </div>
      <!-- salary  -->
      <div>
        <label for="salary">Monthly Salary:</label><br>
        <input required type="text" id="salary" name="salary" placeholder="70000">
      </div>
      <!-- description  -->
      <div>
        <label for="description">Job Description:</label><br>
        <input required type="text" id="description" name="description" placeholder="Details about the job">
      </div>
      <div class="submit">
        <input id="submit" type="submit" name="submit" value="Submit">
      </div>
    </form>
  </section>
  <section class="container footer">
    <p>All Rights Reserved @2025</p>
  </section>
</body>

</html>