<?php
require_once "user.php";
require_once "db.php";

class Student extends User {
    private $db;

    public function __construct($id) {
        parent::__construct($id);
        $this->db = new Database();
    }

    public function viewAttendance() {
        $stmt = $this->db->query(
            "SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC",
            [$this->id]
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function submitExcuse($courseId, $reason) {
        $this->db->query(
            "INSERT INTO excuse_letters (student_id, course_id, reason) VALUES (?, ?, ?)",
            [$this->id, $courseId, $reason]
        );
    }

    public function getExcuseLetters() {
        $stmt = $this->db->query(
            "SELECT el.*, c.name AS course_name 
            FROM excuse_letters el
            JOIN courses c ON el.course_id = c.id
            WHERE el.student_id = ?",
            [$this->id]
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCourses() {
        if (!$this->course_id) return [];
        $stmt = $this->db->query(
            "SELECT * FROM courses WHERE id = ?",
            [$this->course_id]
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** File attendance (time in) */
    public function fileAttendance() {
        $date = date("Y-m-d");
        $time_in = date("H:i:s");

        // Check if already filed today
        $stmt = $this->db->query(
            "SELECT * FROM attendance WHERE student_id = ? AND date = ?",
            [$this->id, $date]
        );

        if ($stmt->rowCount() > 0) {
            return false; // already logged today
        }

        // Lateness check (after 8:00 AM considered late)
        $late_time = "08:00:00";
        $is_late = ($time_in > $late_time) ? 1 : 0;

        $this->db->query(
            "INSERT INTO attendance (student_id, date, time_in, status, is_late) VALUES (?,?,?,?,?)",
            [$this->id, $date, $time_in, "Present", $is_late]
        );

        return true;
    }
}
?>
