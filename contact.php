<?php
require('includes/db.php');
require('includes/header.php');

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $subject = $conn->real_escape_string($_POST['subject']);
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

  if ($conn->query($sql) === TRUE) {
    $msg = "<p class='contact-success'>Thank you! Your message has been saved. We will contact you shortly.</p>";
  } else {
    $msg = "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
  }
}
?>

<section class="container">
  <div class="form-wrap">
    <h2 class="text-center mb-10">Contact Support</h2>
    <p class="text-center text-secondary mb-20">We are here to help you.</p>

    <?php echo $msg; ?>

    <form method="POST">
      <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="name" required placeholder="John Doe">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required placeholder="john@example.com">
      </div>
      <div class="form-group">
        <label>Subject</label>
        <input type="text" name="subject" required placeholder="Login Issue / Billing / General">
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea name="message" rows="5" required placeholder="Describe your issue here..."></textarea>
      </div>
      <button type="submit" class="btn-submit">Send Message</button>
    </form>

    <div class="contact-info">
      <p>Or email us directly at: <strong>support@loklagbe.com</strong></p>
      <p>Call us: <strong>+880 1234 567 890</strong></p>
    </div>
  </div>
</section>

<?php require('includes/footer.php'); ?>