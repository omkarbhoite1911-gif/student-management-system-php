
<?php
require_once "config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid student ID.");
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE students
             SET name=?, email=?, phone=?, course=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "ssssi",
            $name,
            $email,
            $phone,
            $course,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: view_students.php");
            exit;
        } else {
            $error = "Unable to update student. Check whether the email is already used.";
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main">
    <h1>Edit Student</h1>

    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>

    <form method="POST">

        <label>Student Name</label>
        <input type="text" name="name"
        value="<?= htmlspecialchars($student['name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email"
        value="<?= htmlspecialchars($student['email']) ?>" required>

        <label>Phone</label>
        <input type="tel" name="phone"
        value="<?= htmlspecialchars($student['phone']) ?>" required>

        <label>Course</label>
        <input type="text" name="course"
        value="<?= htmlspecialchars($student['course']) ?>" required>

        <button type="submit" class="button">Update Student</button>

        <a href="view_students.php" class="button">Cancel</a>

    </form>
</div>

</body>
</html>
