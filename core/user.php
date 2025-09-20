<?php
require_once "db.php";

class User extends Database {
    protected $id;
    protected $name;
    protected $email;
    protected $role;
    protected $course_id;
    protected $year_level;

    public function __construct($id) {
        parent::__construct(); // initialize Database
        $stmt = $this->query("SELECT * FROM users WHERE id = ?", [$id]);
        $data = $stmt->fetch();
        if ($data) {
            $this->id = $data['id'];
            $this->name = $data['name'];
            $this->email = $data['email'];
            $this->role = $data['role'];
            $this->course_id = $data['course_id'];
            $this->year_level = $data['year_level'];
        }
    }

    // Getters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getRole() { return $this->role; }
    public function getCourseId() { return $this->course_id; }
    public function getYearLevel() { return $this->year_level; }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($this->id) && !empty($this->id);
    }

    // Check if user is admin
    public function isAdmin() {
        return $this->role === 'admin';
    }

    // Check if user is student
    public function isStudent() {
        return $this->role === 'student';
    }
}
?>
