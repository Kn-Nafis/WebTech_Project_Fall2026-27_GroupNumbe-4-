<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["remove"])) {
    $db->deleteCourse((int) ($_POST["id"] ?? 0));
    header("Location: CourseManagement.php");
    exit();
}

$Courses = $db->getCourses();

