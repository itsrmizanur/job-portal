<?php
require('includes/db.php');
require('includes/header.php');
require('includes/auth_check.php');

$uid = $_SESSION['user_id'];
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $address = $conn->real_escape_string($_POST['address']);
  $bio = $conn->real_escape_string($_POST['bio']);

  $sql = "UPDATE users SET name='$name', phone='$phone', address='$address', bio='$bio' WHERE id='$uid'";
  if ($conn->query($sql)) {
    $_SESSION['name'] = $name; // Update session name immediately
    $msg = "<p style='color:green;'>Profile Updated Successfully!</p>";
  } else {
    $msg = "<p style='color:red;'>Error updating profile.</p>";
  }
}

$user = $conn->query("SELECT * FROM users WHERE id='$uid'")->fetch_assoc();
?>

<div class="container">
  <div class="form-wrap">
    <h2 style="text-align:center;">Edit Profile</h2>
    <?php echo $msg; ?>
    <form method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
      </div>
      <div class="form-group">
        <label>Email (Cannot change)</label>
        <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background:#eee;">
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
      </div>
      <div class="form-group">
        <label>Address</label>
        <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
      </div>
      <div class="form-group">
        <label>Bio / Skills</label>
        <textarea name="bio" rows="4"><?php echo htmlspecialchars($user['bio']); ?></textarea>
      </div>
      <button type="submit" class="btn-submit">Save Changes</button>
    </form>
  </div>
</div>

<?php require('includes/footer.php'); ?>