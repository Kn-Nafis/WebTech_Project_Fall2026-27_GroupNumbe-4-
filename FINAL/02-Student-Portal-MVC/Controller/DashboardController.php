<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Subjects = ["Mathematics", "English", "Physics", "Programming"];

$BookingCount = $db->countBookings($StudentId);
$Application = $db->getTutorApplication($StudentId);

$TeachSubject = "";
$TeachRate = "";
$SubjectError = "";
$RateError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["apply"])) {
    $TeachSubject = $_POST["teachSubject"] ?? "";
    $TeachRate = trim($_POST["teachRate"] ?? "");

    if (!in_array($TeachSubject, $Subjects, true)) {
        $SubjectError = "Please choose a subject";
    }
    if ($TeachRate == "" || !is_numeric($TeachRate) || (float) $TeachRate < 100) {
        $RateError = "Enter a rate of at least 100 BDT";
    }

    if ($SubjectError == "" && $RateError == "") {
        if ($db->applyAsTutor($StudentId, $TeachSubject, (float) $TeachRate)) {
            header("Location: Dashboard.php?applied=1");
            exit();
        }
        $Message = "You have already applied.";
    } else {
        $Message = "Please correct the errors above.";
    }
}

if (isset($_GET["applied"])) {
    $Message = "Application sent. An admin will review it.";
    $Application = $db->getTutorApplication($StudentId);
}
