<?php
// Include at the top of every page that only a logged-in student may open.
session_start();

if (empty($_SESSION["student_logged_in"])) {
    header("Location: Login.php");
    exit();
}

$StudentId = (int) $_SESSION["student_id"];
$StudentName = $_SESSION["student_name"] ?? "Student";
