<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["enroll"])) {
    $db->enroll($StudentId, (int) ($_POST["id"] ?? 0));
    header("Location: MyCourses.php");
    exit();
}

$Courses = $db->getActiveCourses($StudentId);
$Enrollments = $db->getEnrollments($StudentId);
