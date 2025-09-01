<?php
require_once 'Student.php';

$student = new Student();
$students = $student->readAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h2>Student List</h2>
    <a href="create.php" class="btn btn-success mb-3">Add New Student</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($students)) : ?>
            <?php foreach ($students as $s) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($s['id']); ?></td>
                    <td><?php echo htmlspecialchars($s['first_name']); ?></td>
                    <td><?php echo htmlspecialchars($s['email']); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $s['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center">No students found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
