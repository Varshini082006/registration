<?php
$name = $email = $phone = $dob = "";
$gender = $course = $address = "";
$success = false;

if (isset($_POST['submit'])) {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $dob = htmlspecialchars($_POST['dob']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);
    $address = htmlspecialchars($_POST['address']);

    if (preg_match('/^[0-9]{10}$/', $_POST['phone'])) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>

<body>

<div class="container">

    <h2>STUDENT REGISTRATION FORM</h2>

    <form method="POST" id="registrationForm">

        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="tel" name="phone" id="phone"
        maxlength="10" required>

        <label>Date of Birth:</label>
        <input type="date" name="dob" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Course:</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>CSE</option>
            <option>ECE</option>
            <option>EEE</option>
            <option>Mechanical</option>
            <option>Civil</option>
        </select>

        <label>Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <button type="submit" name="submit">
            Submit Registration
        </button>

    </form>

    <?php if ($success) { ?>

    <div class="result">

        <h2>Registration Successful!</h2>

        <p><b>Full Name:</b> <?php echo $name; ?></p>
        <p><b>Email:</b> <?php echo $email; ?></p>
        <p><b>Phone:</b> <?php echo $phone; ?></p>
        <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
        <p><b>Gender:</b> <?php echo $gender; ?></p>
        <p><b>Course:</b> <?php echo $course; ?></p>
        <p><b>Address:</b> <?php echo $address; ?></p>

    </div>

    <?php } ?>

</div>

</body>
</html>