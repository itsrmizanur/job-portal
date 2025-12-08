<?php
$conn = new mysqli("localhost", "root", "", "abcjob");
if ($conn->connect_error) {
  die("Database Connection Failed: " . $conn->connect_error);
}
