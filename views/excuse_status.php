<?php
session_start();
require_once '../core/student.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$student = new Student($_SESSION['user_id']);

if (!$student->isLoggedIn() || !$student->isStudent()) {
    header("Location: login.php");
    exit;
}

// Fetch all excuse letters
$excuses = $student->getExcuseLetters();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Excuse Letters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Hello, <?= htmlspecialchars($student->getName()); ?>!</h2>
        <a href="student_attendance.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow-sm p-4">
        <h4 class="mb-3">My Excuse Letters</h4>

        <?php if (!empty($excuses)): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Course</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($excuses as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars($e['course_name']) ?></td>
                        <td><?= htmlspecialchars($e['reason']) ?></td>
                        <td>
                            <?php
                                $statusClass = match($e['status']) {
                                    'Approved' => 'success',
                                    'Rejected' => 'danger',
                                    default => 'warning'
                                };
                            ?>
                            <span class="badge bg-<?= $statusClass ?>"><?= $e['status'] ?></span>
                        </td>
                        <td><?= $e['submitted_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No excuse letters submitted.</div>
        <?php endif; ?>

        <div class="mt-3">
            <a href="submit_excuse.php" class="btn btn-primary me-2">Submit New Excuse</a>
            <a href="student_attendance.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

</body>
</html>
