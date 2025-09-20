<?php
require_once "../core/db.php";
$db = new Database();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "student";
    $course_id = $_POST['course_id'];
    $year_level = $_POST['year_level'];

    $db->query("INSERT INTO users (name, email, password, role, course_id, year_level) VALUES (?,?,?,?,?,?)",
        [$name, $email, $password, $role, $course_id, $year_level]);

    header("Location: login.php");
}
$courses = $db->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Register as Student</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="" disabled selected>-- Select a Course --</option>
                <?php foreach($courses as $c): ?>
                    <option value="<?= $c['id']; ?>"><?= $c['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Year Level</label>
            <input type="number" name="year_level" class="form-control" required>
        </div>
        <button class="btn btn-success">Register</button>
    </form>
</body>
</html>
