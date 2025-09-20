<?php
session_start();
require_once '../core/admin.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$admin = new Admin($_SESSION['user_id']);

if (!$admin->isLoggedIn() || !$admin->isAdmin()) {
    header("Location: login.php");
    exit;
}

// Handle approve/reject actions
if (isset($_GET['action'], $_GET['id'])) {
    $status = $_GET['action'] === 'approve' ? 'Approved' : 'Rejected';
    $admin->updateExcuseStatus($_GET['id'], $status);
    header("Location: manage_excuse.php" . (isset($_GET['course_id']) ? "?course_id=" . $_GET['course_id'] : ""));
    exit;
}

// Get filter course_id from GET
$filterCourseId = $_GET['course_id'] ?? null;

// Fetch excuse letters (optionally filtered)
$excuses = $admin->getExcuseLetters($filterCourseId);

// Get all courses for dropdown
$courses = $admin->getCourses();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Excuse Letters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Excuse Letters</h2>
        <a href="admin_dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow-sm p-4">

        <!-- Filter by Program/Course -->
        <form method="GET" class="mb-4">
            <label for="course_filter" class="form-label">Filter by Program/Course:</label>
            <select name="course_id" id="course_filter" class="form-select w-auto d-inline-block me-2">
                <option value="">All Courses</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= $course['id'] ?>" <?= ($filterCourseId == $course['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($course['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <?php if (!empty($excuses)): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($excuses as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars($e['student_name']) ?></td>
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
                        <td>
                            <?php if ($e['status'] === 'Pending'): ?>
                                <a href="?action=approve&id=<?= $e['id'] ?>&course_id=<?= $filterCourseId ?>" class="btn btn-sm btn-success me-1">Approve</a>
                                <a href="?action=reject&id=<?= $e['id'] ?>&course_id=<?= $filterCourseId ?>" class="btn btn-sm btn-danger">Reject</a>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No excuse letters found for the selected course.</div>
        <?php endif; ?>

    </div>

</body>
</html>
