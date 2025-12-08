<?php
require('includes/db.php');
require('includes/header.php');
require('includes/auth_check.php');

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$uid = $_SESSION['user_id'];

$job_check = $conn->query("SELECT * FROM job_posts WHERE id = $job_id AND user_id = $uid");
if ($job_check->num_rows == 0) {
  die("Permission Denied.");
}
$job = $job_check->fetch_assoc();

if (isset($_GET['action']) && isset($_GET['app_id'])) {
  $status = ($_GET['action'] == 'accept') ? 'accepted' : 'rejected';
  $app_id = (int)$_GET['app_id'];

  $conn->query("UPDATE applications SET status = '$status' WHERE id = $app_id");

  if ($status == 'accepted') {
    $conn->query("UPDATE job_posts SET is_hired = 1 WHERE id = $job_id");
    echo "<script>alert('Applicant Hired! Job is now marked as Closed.'); window.location='view-applicants.php?id=$job_id';</script>";
  } else {
    echo "<script>alert('Applicant Rejected.'); window.location='view-applicants.php?id=$job_id';</script>";
  }
}
?>

<div class="container" style="padding:40px 0; min-height: 60vh;">
  <a href="dashboard.php" style="color:#666; text-decoration:underline;">&larr; Back to Dashboard</a>
  <h2 style="margin-top:15px;">Applicants for: <span style="color:#2980b9;"><?php echo htmlspecialchars($job['title']); ?></span></h2>

  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Applicant Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Cover Letter</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT a.*, u.name, u.email, u.phone 
                        FROM applications a 
                        JOIN users u ON a.applicant_id = u.id 
                        WHERE a.job_id = $job_id 
                        ORDER BY a.id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
        ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['phone']); ?></td>
              <td style="max-width:300px;"><?php echo htmlspecialchars($row['cover_letter']); ?></td>
              <td>
                <span style="font-weight:bold; color:
                            <?php echo ($row['status'] == 'accepted') ? 'green' : (($row['status'] == 'rejected') ? 'red' : 'orange'); ?>">
                  <?php echo ucfirst($row['status']); ?>
                </span>
              </td>
              <td>
                <?php if ($row['status'] == 'pending'): ?>
                  <a href="?id=<?php echo $job_id; ?>&app_id=<?php echo $row['id']; ?>&action=accept" style="color:green; font-weight:bold; margin-right:10px;">Hire</a>
                  <a href="?id=<?php echo $job_id; ?>&app_id=<?php echo $row['id']; ?>&action=reject" style="color:red; font-weight:bold;">Reject</a>
                <?php else: ?>
                  Completed
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile;
        else: ?>
          <tr>
            <td colspan="6" style="text-align:center;">No applications received yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require('includes/footer.php'); ?>