<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["addProgress"])) {
    $db->addProgress((int) ($_POST["id"] ?? 0), $StudentId);
    header("Location: LearningProgress.php");
    exit();
}

$Progress = $db->getEnrollments($StudentId);
