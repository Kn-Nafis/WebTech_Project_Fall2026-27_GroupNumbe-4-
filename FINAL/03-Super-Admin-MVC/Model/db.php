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

    public function emailExist($email)
    {
        $sql = "SELECT id FROM admins WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createAdmin($name, $email, $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hashPassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginAdmin($email, $password)
    {
        $sql = "SELECT id, name, email, password FROM admins WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($admin && password_verify($password, $admin["password"])) {
            return $admin;
        }
        return null;
    }

    // ---------- Manage Users ----------
    public function getStudents()
    {
        $sql = "SELECT id, name, email, interest FROM users WHERE role = 'student' ORDER BY id";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function deleteStudent($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // ---------- Tutor Verification ----------
    public function getTutors()
    {
        $sql = "SELECT t.id, u.name, u.email, t.subject, t.status
                FROM tutors t JOIN users u ON u.id = t.user_id ORDER BY t.id";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function toggleTutorStatus($id)
    {
        $sql = "UPDATE tutors SET status = IF(status = 'Approved', 'Pending', 'Approved') WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // ---------- Manage Courses ----------
    public function getCourses()
    {
        $sql = "SELECT c.id, c.title, u.email AS tutor_email, c.subject, c.status
                FROM courses c JOIN users u ON u.id = c.tutor_id ORDER BY c.id";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function deleteCourse($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // ---------- Manage Bookings ----------
    public function getBookings()
    {
        $sql = "SELECT b.id, s.email AS student_email, t.email AS tutor_email,
                       b.topic, b.booking_date, b.status
                FROM bookings b
                JOIN users s ON s.id = b.student_id
                JOIN users t ON t.id = b.tutor_id
                ORDER BY b.id";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function closeBooking($id)
    {
        $stmt = $this->conn->prepare("UPDATE bookings SET status = 'Closed' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // ---------- Reports / Dashboard ----------
    public function countRows($table, $where = "1")
    {
        $allowed = ["users", "tutors", "courses", "bookings", "admins"];
        if (!in_array($table, $allowed, true)) {
            return 0;
        }
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM $table WHERE $where")->fetch_assoc();
        return (int) $row["total"];
    }
}
