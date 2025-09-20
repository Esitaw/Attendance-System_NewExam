<?php
require_once "db.php";

class Attendance extends Database {
    public function markAttendance($studentId) {
        $time_in = date("H:i:s");
        $is_late = (strtotime($time_in) > strtotime("08:00:00")) ? 1 : 0;
        $this->query("INSERT INTO attendance (student_id, date, time_in, is_late) VALUES (?,?,?,?)", 
            [$studentId, date("Y-m-d"), $time_in, $is_late]);
    }
}
?>
