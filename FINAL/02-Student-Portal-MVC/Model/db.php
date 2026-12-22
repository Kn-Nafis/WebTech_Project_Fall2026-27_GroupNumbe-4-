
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
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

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

    // ---------- Registration / Login ----------

    public function emailExist($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $stmt->store_result();

        $exist = $stmt->num_rows() > 0;

        $stmt->close();

        return $exist;
    }

    public function createStudent($name, $email, $password, $interest)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (name, email, password, role, interest)
                VALUES (?, ?, ?, 'student', ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $hash, $interest);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function loginStudent($email, $password)
    {
        $sql = "SELECT id, name, email, password, interest
                FROM users
                WHERE email = ? AND role = 'student'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }

        return null;
    }

    // ---------- Profile ----------

    public function getUser($id)
    {
        $sql = "SELECT id, name, email, interest
                FROM users WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $user;
    }

    public function updateStudent($id, $name, $interest)
    {
        $sql = "UPDATE users SET name = ?, interest = ? WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $interest, $id);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // ---------- Become a tutor ----------

    public function getTutorApplication($userId)
    {
        $sql = "SELECT subject, hourly_rate, status
                FROM tutors WHERE user_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $application = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $application;
    }

    public function applyAsTutor($userId, $subject, $rate)
    {
        if ($this->getTutorApplication($userId)) {
            return false;
        }

        $sql = "INSERT INTO tutors
                (user_id, subject, hourly_rate, status)
                VALUES (?, ?, ?, 'Pending')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isd", $userId, $subject, $rate);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // ---------- Browse tutors / bookings ----------

    public function getApprovedTutors($excludeUserId)
    {
        $sql = "SELECT u.id, u.name, u.email, t.subject, t.hourly_rate
                FROM tutors t
                JOIN users u ON u.id = t.user_id
                WHERE t.status = 'Approved'
                AND u.id <> ?
                ORDER BY u.name";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $excludeUserId);
        $stmt->execute();

        $tutors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $tutors;
    }

    public function tutorIsApproved($userId)
    {
        $sql = "SELECT id FROM tutors
                WHERE user_id = ? AND status = 'Approved'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $stmt->store_result();

        $approved = $stmt->num_rows() > 0;

        $stmt->close();

        return $approved;
    }

    public function createBooking($studentId, $tutorId, $topic, $date)
    {
        $sql = "INSERT INTO bookings
                (student_id, tutor_id, topic, booking_date, status)
                VALUES (?, ?, ?, ?, 'Pending')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiss", $studentId, $tutorId, $topic, $date);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function getBookings($studentId)
    {
        $sql = "SELECT b.id, u.name AS tutor_name,
                u.email AS tutor_email, b.topic,
                b.booking_date, b.status
                FROM bookings b
                JOIN users u ON u.id = b.tutor_id
                WHERE b.student_id = ?
                ORDER BY b.booking_date DESC, b.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        $bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $bookings;
    }

    public function cancelBooking($id, $studentId)
    {
        $sql = "UPDATE bookings
                SET status = 'Cancelled'
                WHERE id = ? AND student_id = ?
                AND status IN ('Pending', 'Accepted')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $studentId);

        $success = $stmt->execute();
        $affected = $stmt->affected_rows;

        $stmt->close();

        return $success && $affected > 0;
    }

    public function countBookings($studentId)
    {
        $sql = "SELECT COUNT(*) AS total
                FROM bookings WHERE student_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return (int) $result["total"];
    }

    // ---------- Courses / enrollments / progress ----------

    public function getActiveCourses($studentId)
    {
        $sql = "SELECT c.id, c.title, c.subject, c.description,
                u.name AS tutor_name,
                (SELECT COUNT(*) FROM enrollments e
                 WHERE e.course_id = c.id
                 AND e.student_id = ?) AS enrolled
                FROM courses c
                JOIN users u ON u.id = c.tutor_id
                JOIN tutors t ON t.user_id = u.id
                AND t.status = 'Approved'
                WHERE c.status = 'Active'
                ORDER BY c.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        $courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $courses;
    }

    public function enroll($studentId, $courseId)
    {
        $sql = "INSERT IGNORE INTO enrollments (student_id, course_id)
                SELECT ?, c.id FROM courses c
                WHERE c.id = ? AND c.status = 'Active'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $studentId, $courseId);

        $success = $stmt->execute();
        $affected = $stmt->affected_rows;

        $stmt->close();

        return $success && $affected > 0;
    }

    public function getEnrollments($studentId)
    {
        $sql = "SELECT e.id, c.title, c.subject,
                u.name AS tutor_name, e.progress
                FROM enrollments e
                JOIN courses c ON c.id = e.course_id
                JOIN users u ON u.id = c.tutor_id
                WHERE e.student_id = ?
                ORDER BY e.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        $enrollments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $enrollments;
    }

    public function addProgress($enrollmentId, $studentId)
    {
        $sql = "UPDATE enrollments
                SET progress = LEAST(progress + 10, 100)
                WHERE id = ? AND student_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $enrollmentId, $studentId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}
