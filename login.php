<?php
require('includes/db.php');
require('includes/header.php');

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $conn->real_escape_string($_POST['email']);
  $pass = $_POST['password'];

  $result = $conn->query("SELECT * FROM users WHERE email='$email'");
  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($pass, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['name'] = $user['name'];
      echo "<script>window.location='index.php';</script>";
    } else {
      $error = "Invalid Password";
    }
  } else {
    $error = "User not found";
  }
}
?>
<div class="container">
  <div class="form-wrap">
    <h2 style="text-align:center;">Welcome Back</h2>
    <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <form method="POST">
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
      <button type="submit" class="btn-submit">Login</button>
    </form>
    <p style="text-align:center; margin-top:10px;">New? <a href="register.php">Create Account</a></p>
  </div>
</div>
<?php require('includes/footer.php'); ?>