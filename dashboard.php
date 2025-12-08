<?php
require('includes/db.php');
require('includes/header.php');
require('includes/auth_check.php');

$uid = $_SESSION['user_id'];
?>

<div class="container" style="padding:40px 0;">
  <h1>My Dashboard</h1>
  <p>Welcome, <?php echo $_SESSION['name']; ?></p>

  <h2 style="margin-top:40px; border-bottom:2px solid #2980b9; padding-bottom:10px;">Jobs I Posted</h2>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Job Title</th>
          <th>Date Posted</th>
          <th>Applications</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $my_jobs = $conn->query("SELECT * FROM job_posts WHERE user_id = $uid ORDER BY id DESC");
        if ($my_jobs->num_rows > 0):
          while ($job = $my_jobs->fetch_assoc()):
            $app_count = $conn->query("SELECT * FROM applications WHERE job_id = " . $job['id'])->num_rows;
        ?>
            <tr>
              <td><?php echo htmlspecialchars($job['title']); ?></td>
              <td><?php echo date('d M Y', strtotime($job['posted_at'])); ?></td>
              <td><?php echo $app_count; ?> Applicants</td>
              <td>
                <a href="job-details.php?id=<?php echo $job['id']; ?>" style="color:#666; font-size:0.9rem;">View Post</a> |
                <a href="view-applicants.php?id=<?php echo $job['id']; ?>" style="color:#2980b9; font-weight:bold;">Manage Applicants</a>
              </td>
            </tr>
          <?php endwhile;
        else: ?>
          <tr>
            <td colspan="4">You haven't posted any jobs yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <h2 style="margin-top:40px; border-bottom:2px solid #27ae60; padding-bottom:10px;">Jobs I Applied To</h2>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Job Title</th>
          <th>Company</th>
          <th>Applied Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $my_apps = $conn->query("SELECT a.*, j.title, j.company_name 
                                         FROM applications a 
                                         JOIN job_posts j ON a.job_id = j.id 
                                         WHERE a.applicant_id = $uid ORDER BY a.id DESC");
        if ($my_apps->num_rows > 0):
          while ($app = $my_apps->fetch_assoc()):
        ?>
            <tr>
              <td><?php echo htmlspecialchars($app['title']); ?></td>
              <td><?php echo htmlspecialchars($app['company_name']); ?></td>
              <td><?php echo date('d M Y', strtotime($app['applied_at'])); ?></td>
              <td>
                <span style="padding:5px 10px; border-radius:4px; background:
                            <?php echo ($app['status'] == 'pending') ? '#fff3cd' : (($app['status'] == 'accepted') ? '#d4edda' : '#f8d7da'); ?>">
                  <?php echo ucfirst($app['status']); ?>
                </span>
              </td>
            </tr>
          <?php endwhile;
        else: ?>
          <tr>
            <td colspan="4">You haven't applied to any jobs yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require('includes/footer.php'); ?>