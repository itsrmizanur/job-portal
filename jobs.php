<?php
require('includes/db.php');
require('includes/header.php');

$query = "SELECT j.*, 
          (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as app_count 
          FROM job_posts j 
          WHERE 1=1";

if (isset($_GET['q'])) {
  $k = $conn->real_escape_string($_GET['q']);
  $query .= " AND (j.title LIKE '%$k%' OR j.company_name LIKE '%$k%')";
}

$result = $conn->query($query . " ORDER BY j.id DESC");
?>

<div class="container" style="min-height:60vh;">
  <div style="margin:30px 0; text-align:center;">
    <form method="GET">
      <input type="text" name="q" placeholder="Search by Title or Company..." style="padding:12px; width:60%; border:1px solid #ccc; border-radius:5px;">
      <button type="submit" class="btn-nav" style="border:none; cursor:pointer;">Search</button>
    </form>
  </div>

  <div class="grid-container">
    <?php
    if ($result && $result->num_rows > 0):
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

              <span style="font-size:0.85rem; color:#e67e22; font-weight:bold;">
                🔥 <?php echo $row['app_count']; ?> Applied
              </span>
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

    <?php
      endwhile;
    else:
      echo "<p style='text-align:center; width:100%;'>No jobs found.</p>";
    endif;
    ?>
  </div>
</div>

<?php require('includes/footer.php'); ?>