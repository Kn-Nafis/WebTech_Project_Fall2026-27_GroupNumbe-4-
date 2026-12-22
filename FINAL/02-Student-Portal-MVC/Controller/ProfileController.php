<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Interests = ["Mathematics", "English", "Physics", "Programming"];
$User = $db->getUser($StudentId);

$Name = $User["name"];
$Interest = $User["interest"] ?? "";
$NameError = "";
$InterestError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["fullName"] ?? "");
    $Interest = $_POST["interest"] ?? "";

    if ($Name == "") {
        $NameError = "* Please enter your name";
    } else if (strlen($Name) < 3) {
        $NameError = "Name must have at least 3 characters";
    }
    if (!in_array($Interest, $Interests, true)) {
        $InterestError = "Please choose a learning interest";
    }

    if ($NameError == "" && $InterestError == "") {
        if ($db->updateStudent($StudentId, $Name, $Interest)) {
            $_SESSION["student_name"] = $Name;
            if (!empty($_SESSION["tutor_logged_in"])) {
                $_SESSION["tutor_name"] = $Name;
            }
            $Message = "Profile updated successfully.";
        } else {
            $Message = "Update failed. Please try again.";
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
