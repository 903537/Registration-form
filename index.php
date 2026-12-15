<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration Form</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script defer src="script.js"></script>
</head>
<body>
<header><h1>Online Registration Form</h1><p>Enter your details and submit the form</p></header>
<main class="container">
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    function clean($value) { return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8"); }
    $name = clean($_POST["name"]);
    $email = clean($_POST["email"]);
    $phone = clean($_POST["phone"]);
    $dob = clean($_POST["dob"]);
    $gender = clean($_POST["gender"]);
    $course = clean($_POST["course"]);
    $address = clean($_POST["address"]);
    $errors = [];
    if ($name === "" || $email === "" || $phone === "" || $dob === "" || $gender === "" || $course === "") {
        $errors[] = "Please fill in all required fields.";
    }
    if (!filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }
    if ($errors) {
        echo '<section class="result error"><h2>Form not submitted</h2><ul>';
        foreach ($errors as $error) echo '<li>' . $error . '</li>';
        echo '</ul><a href="index.php">Go back</a></section>';
    } else {
        echo '<section class="result"><h2>Registration Successful!</h2><p>Your submitted details are shown below.</p>';
        echo '<div class="details">';
        $items = ["Name"=>$name, "Email"=>$email, "Phone"=>$phone, "Date of Birth"=>$dob, "Gender"=>$gender, "Course"=>$course, "Address"=>$address];
        foreach ($items as $label=>$value) echo '<p><strong>' . $label . ':</strong> ' . ($value !== "" ? nl2br($value) : "Not provided") . '</p>';
        echo '</div><button onclick="window.print()">Print Details</button> <a class="back" href="index.php">New Registration</a></section>';
    }
} else {
?>
<form id="registrationForm" method="POST" action="index.php">
  <label for="name">Full Name *</label><input type="text" id="name" name="name" required>
  <label for="email">Email Address *</label><input type="email" id="email" name="email" required>
  <label for="phone">Phone Number *</label><input type="tel" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" required>
  <label for="dob">Date of Birth *</label><input type="date" id="dob" name="dob" required>
  <label>Gender *</label><div class="radio-row">
    <label><input type="radio" name="gender" value="Female" required> Female</label>
    <label><input type="radio" name="gender" value="Male"> Male</label>
    <label><input type="radio" name="gender" value="Other"> Other</label>
  </div>
  <label for="course">Course Applying For *</label>
  <select id="course" name="course" required><option value="">Select a course</option><option>BCA</option><option>B.Sc.</option><option>B.Com.</option><option>B.E. / B.Tech.</option><option>MCA</option><option>Other</option></select>
  <label for="address">Address</label><textarea id="address" name="address" rows="3"></textarea>
  <button type="submit">Submit Registration</button>
  <button type="reset" class="reset">Clear Form</button>
  <p id="message" aria-live="polite"></p>
</form>
<?php } ?>
</main>
<footer>Online Registration Application</footer>
</body>
</html>
