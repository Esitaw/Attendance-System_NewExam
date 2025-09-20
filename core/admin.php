<?php
require_once "user.php";

class Admin extends User {
    public function addCourse($courseName) {
        $this->query("INSERT INTO courses (name) VALUES (?)", [$courseName]);
    }

    public function viewAttendanceByCourse($courseId, $yearLevel) {
        $sql = "SELECT u.name, a.date, a.time_in, a.status, a.is_late 
                FROM attendance a
                JOIN users u ON a.student_id = u.id
                WHERE u.course_id = ? AND u.year_level = ?";
        $stmt = $this->query($sql, [$courseId, $yearLevel]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getExcuseLetters($courseId = null) {
        $sql = "SELECT el.*, u.name AS student_name, c.name AS course_name
                FROM excuse_letters el
                JOIN users u ON el.student_id = u.id
                JOIN courses c ON el.course_id = c.id";
        $params = [];

        if ($courseId) {
            $sql .= " WHERE el.course_id = ?";
            $params[] = $courseId;
        }

        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateExcuseStatus($excuseId, $status) {
        $this->query(
            "UPDATE excuse_letters SET status = ? WHERE id = ?",
            [$status, $excuseId]
        );
    }

    public function getCourses() {
        $stmt = $this->query("SELECT * FROM courses");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
