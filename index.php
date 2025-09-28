<?php
require('jobs9.php')
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ABC JOB | Home</title>
  <link rel="stylesheet" href="./css/style.css" />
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
  <section class="container">
    <div class="hero">
      <div class="hero-left">
        <h1>
          Lorem sit amet ipsum <br />
          dolor sit amet consectetur.
        </h1>
        <p>
          Lorem ipsum dolor sit amet consectetur, adipisicing
          elit. Accusamus voluptatum possimus repellendus
          consequuntur eos!
        </p>
        <div class="hero-btns">
          <button class="btn hero-btn-1"><a href="./jobs.php">Find Work</a></button>

        </div>
      </div>
      <div class="hero-right">
        <img src="./img/hero-img.jpg" alt="" />
      </div>
    </div>
  </section>
  <!-- popular categories -->
  <section class="container">
    <div class="cat-text">
      <h3>Popular Categories</h3>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        <br />
        Nam et velit illum, recusandae tempore facilis.
      </p>
    </div>
    <div class="cat-cards">
      <div class="cat-card">
        <div class="cat-icon">
          <img src="./img/icons/icon.png" alt="" />
        </div>
        <div class="cat-text">
          <h4>Web Development</h4>
          <h5>74 Jobs</h5>
        </div>
      </div>
      <div class="cat-card">
        <div class="cat-icon">
          <img src="./img/icons/icon.png" alt="" />
        </div>
        <div class="cat-text">
          <h4>Web Design</h4>
          <h5>74 Jobs</h5>
        </div>
      </div>
      <div class="cat-card">
        <div class="cat-icon">
          <img src="./img/icons/icon.png" alt="" />
        </div>
        <div class="cat-text">
          <h4>IT Support</h4>
          <h5>74 Jobs</h5>
        </div>
      </div>
      <div class="cat-card">
        <div class="cat-icon">
          <img src="./img/icons/icon.png" alt="" />
        </div>
        <div class="cat-text">
          <h4>Graphic Design</h4>
          <h5>74 Jobs</h5>
        </div>
      </div>
      <div class="cat-card">
        <div class="cat-icon">
          <img src="./img/icons/icon.png" alt="" />
        </div>
        <div class="cat-text">
          <h4>Digital Marketing</h4>
          <h5>74 Jobs</h5>
        </div>
      </div>
    </div>
  </section>
  <!-- job section  -->
  <section class="job container">
    <h3>Latest Jobs</h3>
    <div class="job-cards">
      <?php echo $job_cards_html; ?>
    </div>

    <div class="browse-more-jobs">
      <button><a href="./jobs.php">Browse More Jobs</a></button>
    </div>

  </section>
  <section class="container footer">
    <p>All Rights Reserved @2025</p>
  </section>
</body>

</html>