<?php require('includes/db.php');
require('includes/header.php'); ?>

<header class="container hero">
  <div class="hero-text">
    <h1>Find Work or <br>Hire Talent</h1>
    <p>The easiest way to connect with skilled professionals and find opportunities near you.</p>
    <br>
    <a href="jobs.php" class="btn-nav" style="padding:15px 30px; font-size:1.1rem;">Browse Opportunities</a>
  </div>
  <div class="hero-img">
    <img src="./img/job.png" alt="Job Search">
  </div>
</header>

<section class="container info-section">
  <h2 style="margin-bottom:20px;">Latest Jobs</h2>
  <div class="grid-container">
    <?php
    $sql = "SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as app_count 
            FROM job_posts j ORDER BY j.id DESC LIMIT 6";
    $result = $conn->query($sql);

    if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
        $is_hired = isset($row['is_hired']) && $row['is_hired'] == 1;
        $status_badge = $is_hired
          ? '<span style="background:red; color:white; padding:3px 8px; border-radius:4px; font-size:0.8rem;">CLOSED</span>'
          : '<span style="background:green; color:white; padding:3px 8px; border-radius:4px; font-size:0.8rem;">ACTIVE</span>';
    ?>
        <div class="card" style="<?php echo $is_hired ? 'opacity:0.7;' : ''; ?>">
          <div>
            <div style="display:flex; justify-content:space-between;">
              <h3><?php echo htmlspecialchars($row['title']); ?></h3>
              <?php echo $status_badge; ?>
            </div>
            <h4><?php echo htmlspecialchars($row['company_name']); ?></h4>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
              <span class="tag"><?php echo htmlspecialchars($row['job_type']); ?></span>
              <span style="font-size:0.85rem; color:#e67e22; font-weight:bold;">🔥 <?php echo $row['app_count']; ?> Applied</span>
            </div>
            <p style="font-size:0.9rem; color:#666;">📍 <?php echo htmlspecialchars($row['location']); ?></p>
          </div>
          <div>
            <div class="salary"><?php echo number_format($row['salary']); ?> BDT</div>
            <a href="job-details.php?id=<?php echo $row['id']; ?>" class="btn-outline">
              <?php echo $is_hired ? 'View (Closed)' : 'View Details'; ?>
            </a>
          </div>
        </div>
    <?php endwhile;
    else: echo "<p>No jobs posted yet.</p>";
    endif; ?>
  </div>
</section>

<section class="container info-section">
  <h2 class="section-title">How Lok Lagbe Works</h2>
  <p class="section-subtitle">Find your dream job in three simple steps</p>

  <div class="steps-grid">
    <div class="step-card bg-blue">
      <span class="step-badge">1</span>
      <h3>Search Everything</h3>
      <p>Type a role, skill, or city. Lok Lagbe shows you every relevant job in Bangladesh — from tech startups to local businesses.</p>
    </div>
    <div class="step-card bg-purple">
      <span class="step-badge">2</span>
      <h3>Get Matched</h3>
      <p>Use filters for industry, salary, and location. We highlight jobs that match your profile so you don't waste time.</p>
    </div>
    <div class="step-card bg-green">
      <span class="step-badge">3</span>
      <h3>Apply Fast</h3>
      <p>Open the job details and apply in a click using your profile. Track your application status directly from your dashboard.</p>
    </div>
  </div>
</section>

<section class="container info-section">
  <h2 class="section-title">Why Job Seekers Choose Lok Lagbe</h2>
  <p class="section-subtitle">Find out how we make job searching easier and more effective.</p>

  <div class="features-grid">
    <div class="feature-card">
      <h3>All Jobs, One Platform</h3>
      <p>Stop hopping between sites. Get a complete view of the market in minutes.</p>
    </div>
    <div class="feature-card">
      <h3>Smart, Relevant Matches</h3>
      <p>Find roles that truly fit your skills, experience, and career goals.</p>
    </div>
    <div class="feature-card">
      <h3>Fast, Free & Mobile-Friendly</h3>
      <p>Apply from any device, anywhere. Lok Lagbe is completely free for candidates.</p>
    </div>
    <div class="feature-card">
      <h3>Daily Updates</h3>
      <p>Fresh listings appear every day so you never miss an opportunity.</p>
    </div>
  </div>
</section>

<?php require('includes/footer.php'); ?>