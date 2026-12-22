<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "learnmate";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection Failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // run a prepared SELECT and return every row
    private function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types != "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // run a prepared INSERT / UPDATE / DELETE, return affected rows (or -1 on error)
    private function execute($sql, $types, $params)
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $ok = $stmt->execute();
        $affected = $ok ? $stmt->affected_rows : -1;
        $stmt->close();
        return $affected;
    }

    // ---------- Registration / Login ----------
    public function emailExist($email)
    {
        return count($this->fetchAll("SELECT id FROM users WHERE email = ?", "s", [$email])) > 0;
    }

    // creates the user row and the tutor row together (status starts as Pending)
    public function createTutor($name, $email, $password, $subject, $rate)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->conn->begin_transaction();
        $a = $this->execute("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'tutor')", "sss", [$name, $email, $hash]);
        if ($a < 1) {
            $this->conn->rollback();
            return false;
        }
        $userId = $this->conn->insert_id;
        $b = $this->execute("INSERT INTO tutors (user_id, subject, hourly_rate, status) VALUES (?, ?, ?, 'Pending')", "isd", [$userId, $subject, $rate]);
        if ($b < 1) {
            $this->conn->rollback();
            return false;
        }
        $this->conn->commit();
        return true;
    }

    // returns user + tutor status for an email, or null (password is checked in the controller)
    public function findTutorByEmail($email)
    {
        $sql = "SELECT u.id, u.name, u.email, u.password, u.role, t.status
                FROM users u JOIN tutors t ON t.user_id = u.id WHERE u.email = ?";
        $rows = $this->fetchAll($sql, "s", [$email]);
        return $rows ? $rows[0] : null;
    }

    // ---------- Profile ----------
    public function getProfile($userId)
    {
        $sql = "SELECT u.id, u.name, u.email, u.role, t.subject, t.hourly_rate, t.status
                FROM users u JOIN tutors t ON t.user_id = u.id WHERE u.id = ?";
        $rows = $this->fetchAll($sql, "i", [$userId]);
        return $rows ? $rows[0] : null;
    }

    public function updateProfile($userId, $name, $subject, $rate)
    {
        $a = $this->execute("UPDATE users SET name = ? WHERE id = ?", "si", [$name, $userId]);
        $b = $this->execute("UPDATE tutors SET subject = ?, hourly_rate = ? WHERE user_id = ?", "sdi", [$subject, $rate, $userId]);
        return $a >= 0 && $b >= 0;
    }

    // ---------- Dashboard numbers ----------
    public function countPendingSessions($tutorId)
    {
        $rows = $this->fetchAll("SELECT COUNT(*) AS total FROM bookings WHERE tutor_id = ? AND status = 'Pending'", "i", [$tutorId]);
        return (int) $rows[0]["total"];
    }

    // ---------- Courses ----------
    public function addCourse($tutorId, $title, $subject, $description)
    {
        $sql = "INSERT INTO courses (tutor_id, title, subject, description, status) VALUES (?, ?, ?, ?, 'Active')";
        return $this->execute($sql, "isss", [$tutorId, $title, $subject, $description]) > 0;
    }

    public function getCourses($tutorId)
    {
        $sql = "SELECT c.id, c.title, c.subject, c.description, c.status,
                       (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS students
                FROM courses c WHERE c.tutor_id = ? ORDER BY c.id";
        return $this->fetchAll($sql, "i", [$tutorId]);
    }

    public function deleteCourse($id, $tutorId)
    {
        return $this->execute("DELETE FROM courses WHERE id = ? AND tutor_id = ?", "ii", [$id, $tutorId]) > 0;
    }

    // ---------- Availability ----------
    public function addSlot($tutorId, $day, $start, $end)
    {
        $sql = "INSERT INTO availability (tutor_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)";
        return $this->execute($sql, "isss", [$tutorId, $day, $start, $end]) > 0;
    }

    public function getSlots($tutorId)
    {
        $sql = "SELECT id, day_of_week, TIME_FORMAT(start_time, '%H:%i') AS start_time,
                       TIME_FORMAT(end_time, '%H:%i') AS end_time
                FROM availability WHERE tutor_id = ?
                ORDER BY FIELD(day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), start_time";
        return $this->fetchAll($sql, "i", [$tutorId]);
    }

    public function deleteSlot($id, $tutorId)
    {
        return $this->execute("DELETE FROM availability WHERE id = ? AND tutor_id = ?", "ii", [$id, $tutorId]) > 0;
    }

    // ---------- Sessions (bookings made by students) ----------
    public function getSessions($tutorId)
    {
        $sql = "SELECT b.id, u.name AS student_name, u.email AS student_email, b.topic, b.booking_date, b.status
                FROM bookings b JOIN users u ON u.id = b.student_id
                WHERE b.tutor_id = ? ORDER BY b.booking_date DESC, b.id DESC";
        return $this->fetchAll($sql, "i", [$tutorId]);
    }

    // only a Pending request can be accepted or rejected
    public function setSessionStatus($id, $tutorId, $status)
    {
        $sql = "UPDATE bookings SET status = ? WHERE id = ? AND tutor_id = ? AND status = 'Pending'";
        return $this->execute($sql, "sii", [$status, $id, $tutorId]) > 0;
    }

    // ---------- My students ----------
    public function getStudents($tutorId)
    {
        $sql = "SELECT u.name, u.email, c.title, e.progress
                FROM enrollments e
                JOIN courses c ON c.id = e.course_id
                JOIN users u ON u.id = e.student_id
                WHERE c.tutor_id = ? ORDER BY c.title, u.name";
        return $this->fetchAll($sql, "i", [$tutorId]);
    }
}
