<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Subjects = ["Mathematics", "English", "Physics", "Programming"];
$Profile = $db->getProfile($TutorId);

$Name = $Profile["name"];
$Subject = $Profile["subject"];
$Rate = $Profile["hourly_rate"];
$NameError = $SubjectError = $RateError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["fullName"] ?? "");
    $Subject = $_POST["subject"] ?? "";
    $Rate = trim($_POST["rate"] ?? "");

    if ($Name == "") {
        $NameError = "* Please enter your name";
    } else if (strlen($Name) < 3) {
        $NameError = "Name must have at least 3 characters";
    }
    if (!in_array($Subject, $Subjects, true)) {
        $SubjectError = "Please choose your expert subject";
    }
    if ($Rate == "" || !is_numeric($Rate) || (float) $Rate < 100) {
        $RateError = "Hourly rate must be at least 100 BDT";
    }

    if ($NameError == "" && $SubjectError == "" && $RateError == "") {
        if ($db->updateProfile($TutorId, $Name, $Subject, (float) $Rate)) {
            $_SESSION["tutor_name"] = $Name;
            if (!empty($_SESSION["student_logged_in"])) {
                $_SESSION["student_name"] = $Name;
            }
            $Message = "Profile updated successfully.";
        } else {
            $Message = "Update failed. Please try again.";
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
