
<?php
require_once "config/database.php";

$success = "";
$error = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO students (name, email, phone, course)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $name,
            $email,
            $phone,
            $course
        );

        if ($stmt->execute()) {
            $success = "Student registered successfully!";
        } else {
            $error = $stmt->errno == 1062
                ? "This email is already registered."
                : "Unable to register student. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="sidebar">
    <h2>SMS Portal</h2>
    <a href="index.php">Dashboard</a>
    <a href="add_student.php">Add Student</a>
    <a href="view_students.php">View Students</a>
</div>

<div class="main">

    <h1>Register New Student</h1>
    <p>Enter student information below.</p>

    <?php if ($success): ?>
        <p style="color:green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form action="add_student.php" method="POST">

        <label>Student Name</label>
        <input type="text" name="name"
        placeholder="Enter full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
        placeholder="Enter email" required>

        <label>Mobile Number</label>
        <input type="tel" name="phone"
        placeholder="Enter mobile number" required>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="Computer Engineering">Computer Engineering</option>
            <option value="AIML">AIML</option>
            <option value="Information Technology">Information Technology</option>
            <option value="Mechanical Engineering">Mechanical Engineering</option>
        </select>

        <button type="submit" name="submit" class="button">
            Register Student
        </button>

    </form>

</div>

</body>
</html>

