<?php
require('includes/db.php');
require('includes/header.php');

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $phone = $conn->real_escape_string($_POST['phone']);

  $sql = "INSERT INTO users (name, email, password, phone) VALUES ('$name', '$email', '$pass', '$phone')";
  if ($conn->query($sql)) {
    echo "<script>alert('Account Created! Please Login.'); window.location='login.php';</script>";
  } else {
    $error = "Error: Email already exists.";
  }
}
?>
<div class="container">
  <div class="form-wrap">
    <h2 style="text-align:center;">Create Account</h2>
    <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <form method="POST">
      <div class="form-group"><label>Full Name</label><input type="text" name="name" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
      <button type="submit" class="btn-submit">Register</button>
    </form>
    <p style="text-align:center; margin-top:10px;">Already have an account? <a href="login.php">Login</a></p>
  </div>
</div>
<?php require('includes/footer.php'); ?>