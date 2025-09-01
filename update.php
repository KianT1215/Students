<?php
require_once 'Student.php';

$student = new Student();
$message = '';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$data = $student->read($id);
if (!$data) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $email = $_POST['email'] ?? '';


    if (!preg_match('/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$/', $email)) {
        $message = "Error: Only gmail.com or yahoo.com email addresses are allowed.";
    } else {
        if ($student->update($id, $first_name, $email)) {
            header("Location: index.php");
            exit;
        } else {
            $message = "Error updating student.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <style>
        input[type="text"], input[type="email"] {
            width: 300px;
            padding: 8px;
            margin: 5px 0 10px 0;
            display: block;
        }
        button, .back-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button {
            background-color: #007bff;
            color: white;
        }
        .back-btn {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }
        label {
            font-weight: bold;
        }
        .message {
            color: red;
        }
    </style>
</head>
<body>

<h2>Update Student</h2>

<?php if ($message): ?>
    <p class="message"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form id="studentForm" method="POST" action="update.php?id=<?php echo htmlspecialchars($id); ?>">
    <label for="first_name">First Name</label>
    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($data['first_name']); ?>" required>

    <label for="email">Email (only gmail.com or yahoo.com)</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>

    <button type="submit">Update</button>
    <a href="index.php" class="back-btn">Back to List</a>
</form>

<script>
document.getElementById('studentForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value.trim();
    if (!email.match(/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$/)) {
        alert('Only gmail.com or yahoo.com email addresses are allowed.');
        e.preventDefault
