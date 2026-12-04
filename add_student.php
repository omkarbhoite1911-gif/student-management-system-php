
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

    <form action="add_student.php" method="POST">

        <label>Student Name</label>
        <input type="text" name="name" placeholder="Enter full name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter email" required>

        <label>Mobile Number</label>
        <input type="tel" name="phone" placeholder="Enter mobile number" required>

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
