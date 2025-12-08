<?php
require('../includes/db.php');

$user = "admin";
$pass = password_hash("1234", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password) VALUES ('$user', '$pass')";
if ($conn->query($sql) === TRUE) {
  echo "Admin user created successfully! <br> Username: admin <br> Password: 1234 <br> <a href='login.php'>Go to Login</a>";
} else {
  echo "Error: " . $conn->error;
}

