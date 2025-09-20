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

// Handle form submission
$message = '';
$messageType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = $_POST['course_id'] ?? null;
    $reason = trim($_POST['reason'] ?? '');

    if ($courseId && $reason) {
        $student->submitExcuse($courseId, $reason);
        $message = "Excuse letter submitted successfully.";
        $messageType = "success";
    } else {
        $message = "Please select a course and provide a reason.";
        $messageType = "warning";
    }
}

// Get assigned course(s) for dropdown
$courses = $student->getCourses();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Excuse Letter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Hello, <?= htmlspecialchars($student->getName()); ?>!</h2>
        <a href="student_attendance.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow-sm p-4">
        <h4 class="mb-3">Submit Excuse Letter</h4>

        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="course" class="form-label">Course</label>
                <select name="course_id" id="course" class="form-select" required>
                    <option value="">Select Course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="reason" class="form-label">Reason</label>
                <textarea name="reason" id="reason" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="excuse_status.php" class="btn btn-warning ms-2">View My Excuse Letters</a>
        </form>
    </div>

</body>
</html>
