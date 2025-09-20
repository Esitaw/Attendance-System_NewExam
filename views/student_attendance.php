<?php
session_start();
require_once "../core/student.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit;
}

$student = new Student($_SESSION['user_id']);
$records = $student->viewAttendance();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['file_attendance'])) {
    $success = $student->fileAttendance();
    $records = $student->viewAttendance();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome, <?= htmlspecialchars($student->getName()); ?>!</h2>
        <a href="login.php" class="btn btn-outline-secondary">Logout</a>
    </div>

    <!-- Navigation for Excuse Letters -->
    <div class="mb-3">
        <a href="submit_excuse.php" class="btn btn-info me-2">Submit Excuse Letter</a>
        <a href="excuse_status.php" class="btn btn-warning">View Excuse Status</a>
    </div>

    <form method="POST" class="mb-3">
        <button type="submit" name="file_attendance" class="btn btn-primary">
            File Attendance (Time In)
        </button>
    </form>

    <?php if (isset($success)): ?>
        <?php if ($success): ?>
            <div class="alert alert-success">Attendance filed successfully!</div>
        <?php else: ?>
            <div class="alert alert-warning">You already filed attendance today.</div>
        <?php endif; ?>
    <?php endif; ?>

    <h4 class="mt-4">My Attendance History</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Time In</th>
                <th>Status</th>
                <th>Late?</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($records) > 0): ?>
                <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['date']); ?></td>
                    <td><?= htmlspecialchars($row['time_in']); ?></td>
                    <td><?= htmlspecialchars($row['status']); ?></td>
                    <td><?= $row['is_late'] ? "Yes" : "No"; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No attendance records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
