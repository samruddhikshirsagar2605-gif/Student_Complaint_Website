<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "complaints_db");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['search'])) {
  $email = $_POST['email'];

  // Check if email exists in submitform table
  $check = mysqli_query($conn, "SELECT * FROM submitform WHERE emailid='$email'");

  if (mysqli_num_rows($check) > 0) {
    // Email found — now search complaint status
    $result = mysqli_query($conn, "SELECT * FROM complaint_status WHERE emailid='$email'");

    if (mysqli_num_rows($result) > 0) {
      echo "<h2>Complaint Details</h2>";
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<h3>Complaint ID: " . $row['id'] . "</h3>";
        echo "<p><b>Status:</b> " . $row['status'] . "</p>";
        echo "<hr>";
      }
    } else {
      echo "<p style='color:red;'>No complaint found for this email.</p>";
    }
  } else {
    echo "<p style='color:red;'>Email not registered in submitform table!</p>";
  }
}
?>

<!-- Simple HTML form -->
<form method="post" style="margin-top:50px; text-align:center;">
  <label>Enter your email:</label><br><br>
  <input type="email" name="email" required>
  <button type="submit" name="search">Check Status</button>
</form>