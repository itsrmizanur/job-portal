<?php
require('includes/db.php');
require('includes/header.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = $conn->query("SELECT * FROM job_posts WHERE id = $id");

if ($result->num_rows == 0) {
  echo "<div class='container' style='padding:50px; text-align:center;'><h2>Job not found.</h2></div>";
  require('includes/footer.php');
  exit;
}

$job = $result->fetch_assoc();

$is_hired = isset($job['is_hired']) && $job['is_hired'] == 1;
$status_badge = $is_hired
  ? '<span style="background:red; color:white; padding:5px 12px; border-radius:20px; font-size:1rem; vertical-align:middle;">CLOSED</span>'
  : '<span style="background:green; color:white; padding:5px 12px; border-radius:20px; font-size:1rem; vertical-align:middle;">ACTIVE</span>';

if (isset($_POST['apply'])) {
  if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location='login.php';</script>";
  } else {
    $uid = $_SESSION['user_id'];
    $cover = $conn->real_escape_string($_POST['cover_letter']);

    if ($is_hired) {
      echo "<script>alert('Error: This job is closed.');</script>";
    } elseif ($uid == $job['user_id']) {
      echo "<script>alert('You cannot apply to your own job!');</script>";
    } else {
      $check = $conn->query("SELECT * FROM applications WHERE job_id=$id AND applicant_id=$uid");
      if ($check->num_rows > 0) {
        echo "<script>alert('You have already applied.');</script>";
      } else {
        $conn->query("INSERT INTO applications (job_id, applicant_id, cover_letter) VALUES ('$id', '$uid', '$cover')");
        echo "<script>alert('Application Sent Successfully!'); window.location='dashboard.php';</script>";
      }
    }
  }
}
?>

<div class="container" style="padding:40px 0;">
  <div style="background:white; padding:40px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05);">

    <div style="border-bottom:1px solid #eee; padding-bottom:20px; margin-bottom:20px;">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
        <h1 style="color:#2c3e50; margin:0;">
          <?php echo htmlspecialchars($job['title']); ?>
        </h1>
        <?php echo $status_badge; ?>
      </div>

      <p style="color:#666; font-size:1.1rem; margin-top:10px;">
        <?php echo htmlspecialchars($job['company_name']); ?> |
        <span style="color:#2980b9; font-weight:600;"><?php echo htmlspecialchars($job['job_type']); ?></span>
      </p>
    </div>

    <div style="display:flex; gap:40px; margin-bottom:30px; flex-wrap:wrap; background:#f8f9fa; padding:20px; border-radius:8px;">
      <div>
        <small style="color:#888; display:block;">📍 Location</small>
        <strong><?php echo htmlspecialchars($job['location']); ?></strong>
      </div>
      <div>
        <small style="color:#888; display:block;">💰 Salary</small>
        <strong><?php echo number_format($job['salary']); ?> BDT</strong>
      </div>
      <div>
        <small style="color:#888; display:block;">📅 Deadline</small>
        <strong><?php echo date('d M Y', strtotime($job['deadline'])); ?></strong>
      </div>
    </div>

    <h3 style="margin-bottom:15px; color:#2c3e50;">Job Description</h3>
    <p style="white-space: pre-line; line-height:1.8; color:#444; font-size:1.05rem;">
      <?php echo htmlspecialchars($job['description']); ?>
    </p>

    <div style="margin-top:50px; background:#fff; border:2px solid #f1f1f1; padding:30px; border-radius:10px;">

      <?php if ($is_hired): ?>
        <div style="text-align:center; padding:20px;">
          <h2 style="color:red; margin-bottom:10px;">⛔ Applications Closed</h2>
          <p>This position has been filled. You can no longer apply.</p>
          <a href="jobs.php" class="btn-outline" style="display:inline-block; width:auto; margin-top:10px;">Browse Other Jobs</a>
        </div>

      <?php elseif (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $job['user_id']): ?>
        <div style="text-align:center; background:#e3f2fd; padding:15px; border-radius:5px; color:#0d47a1;">
          <strong>ℹ️ You posted this job.</strong> <br>
          <a href="view-applicants.php?id=<?php echo $id; ?>" style="text-decoration:underline; color:#0d47a1;">Manage Applicants here</a>
        </div>

      <?php else: ?>
        <h3 style="margin-bottom:15px;">Apply for this position</h3>
        <form method="POST">
          <label style="font-weight:bold; display:block; margin-bottom:5px;">Cover Letter</label>
          <textarea name="cover_letter" placeholder="Why are you a good fit for this role?" style="width:100%; padding:15px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; font-family:inherit;" rows="5" required></textarea>

          <button type="submit" name="apply" class="btn-submit" style="width:auto; padding:12px 40px; font-size:1.1rem;">
            Submit Application
          </button>
        </form>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php require('includes/footer.php'); ?>