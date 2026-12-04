
<?php
require_once "config/database.php";

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM students
        WHERE name LIKE ?
        OR email LIKE ?
        OR course LIKE ?
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$keyword = "%" . $search . "%";
$stmt->bind_param("sss", $keyword, $keyword, $keyword);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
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

    <h1>Student Records</h1>
    <p>Manage all registered students.</p>

    <?php if (isset($_GET['deleted'])): ?>
        <p style="color:green;">Student deleted successfully.</p>
    <?php endif; ?>

    <form method="GET">
        <input type="text" name="search"
        placeholder="Search student..."
        value="<?= htmlspecialchars($search) ?>">

        <button class="button" type="submit">Search</button>
        <a href="view_students.php" class="button">Reset</a>
    </form>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?= (int)$row['id'] ?></td>

                    <td><?= htmlspecialchars($row['name']) ?></td>

                    <td><?= htmlspecialchars($row['email']) ?></td>

                    <td><?= htmlspecialchars($row['phone']) ?></td>

                    <td><?= htmlspecialchars($row['course']) ?></td>

                    <td>
                        <a class="button"
                        href="edit_student.php?id=<?= (int)$row['id'] ?>">
                            Edit
                        </a>

                        <form method="POST"
                        action="delete_student.php"
                        onsubmit="return confirm('Are you sure you want to delete this student?');">

                            <input type="hidden" name="id"
                            value="<?= (int)$row['id'] ?>">

                            <button type="submit"
                            class="delete-button">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">No students found.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

