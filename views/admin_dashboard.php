<?php
session_start();
require_once "../core/admin.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$admin = new Admin($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['course_name'])) {
    $admin->addCourse($_POST['course_name']);
}

$courses = $admin->getCourses();
$attendanceData = [];

if (isset($_GET['course_id']) && isset($_GET['year_level'])) {
    $attendanceData = $admin->viewAttendanceByCourse($_GET['course_id'], $_GET['year_level']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <a href="login.php" class="btn btn-outline-secondary">Logout</a>
    </div>

    <!-- Navigation for Excuse Letters -->
    <div class="mb-4">
        <a href="manage_excuse.php" class="btn btn-warning">Manage Excuse Letters</a>
    </div>

    <h4>Add Course</h4>
    <form method="POST" class="mb-4">
        <input type="text" name="course_name" class="form-control" placeholder="Course Name" required>
        <button class="btn btn-success mt-2">Add</button>
    </form>

    <h4>View Attendance by Course/Year</h4>
    <form method="GET">
        <select name="course_id" class="form-control mb-2">
            <?php foreach($courses as $c) echo "<option value='{$c['id']}'>{$c['name']}</option>"; ?>
        </select>
        <input type="number" name="year_level" placeholder="Year Level" class="form-control mb-2">
        <button class="btn btn-primary">View</button>
    </form>

    <?php if($attendanceData): ?>
        <h4 class="mt-4">Attendance Records</h4>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                    <th>Late?</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($attendanceData as $row): ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['date'] ?></td>
                    <td><?= $row['time_in'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['is_late'] ? "Yes" : "No" ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
