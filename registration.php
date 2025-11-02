<?php
// registration.php

$success = "";
$error = "";

// --- Handle form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") 

    // Collect and sanitize form data
    $firstName = htmlspecialchars(trim($_POST["first_name"]));
    $lastName  = htmlspecialchars(trim($_POST["last_name"]));
    $email     = htmlspecialchars(trim($_POST["email"]));
    $city      = htmlspecialchars(trim($_POST["city"]));
    $state     = htmlspecialchars(trim($_POST["state"]));
    $zip       = htmlspecialchars(trim($_POST["zip"]));
    $complaintType = htmlspecialchars(trim($_POST["complaint_type"]));

    // Simple validation
    if (empty($firstName) || empty($lastName) || empty($email)) {
        $error = "Please fill in all required fields.";
    } else {
        // Example DB insert
        $conn = new mysqli("localhost", "root", "", "complaints_db");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "INSERT INTO submitform(first_name, last_name, emailid, city, state, zip, complaint_Type)
                VALUES ('$firstName', '$lastName', '$email', '$city', '$state', '$zip', '$complaintType')";
                if(mysqli_query($conn, $sql)){
        // ✅ Insert also into complaint_status table
        $status_sql = "INSERT INTO complaint_status(emailid, status) VALUES ('$email', 'Pending')";
        mysqli_query($conn, $status_sql);

        if ($conn->query($sql) === TRUE) {
            $success = "Form submitted successfully! Thank you, $firstName.";
        } else {
            $error = "Error: " . $conn->error;
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complaint Registration</title>
<style>
body {font-family: Arial, sans-serif; background:#f8f9fa; padding:20px;}
.container {background:#fff; max-width:600px; margin:50px auto; padding:30px; border-radius:8px; box-shadow:0 0 10px #ccc;}
h2 {text-align:center;}
label {display:block; margin-top:10px; font-weight:bold;}
input, select {width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:4px;}
button {margin-top:20px; background:#007bff; color:#fff; border:none; padding:12px; border-radius:5px; cursor:pointer;}
button:hover {background:#0056b3;}
.message {text-align:center; color:green;}
.error {text-align:center; color:red;}
</style>
</head>
<body>
<div class="container">
  <h2>Complaint Registration Form</h2>
  <?php if ($success) echo "<p class='message'>$success</p>"; ?>
  <?php if ($error) echo "<p class='error'>$error</p>"; ?>

  <form method="POST" action="">
    <label>First Name *</label>
    <input type="text" name="first_name" required>

    <label>Last Name *</label>
    <input type="text" name="last_name" required>

    <label>Email *</label>
    <input type="email" name="email" required>

    <label>City</label>
    <input type="text" name="city">

    <label>State</label>
    <input type="text" name="state">

    <label>ZIP</label>
    <input type="text" name="zip">

    <label>Complaint Type</label>
    <select name="complaint_type">
      <option value="">--Select--</option>
      <option value="Service">Academic and Non Academic</option>
      <option value="Billing">Sexual Harassment</option>
      <option value="Product">Discrinimation</option>
       <option value="Product">Grievance</option>
      <option value="Other">Other</option>
    </select>

    <button type="submit">Submit</button>
  </form>
</div>
</body>
</html>
