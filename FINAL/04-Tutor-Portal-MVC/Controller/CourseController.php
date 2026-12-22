<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Subjects = ["Mathematics", "English", "Physics", "Programming"];

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["delete"])) {
    $db->deleteCourse((int) ($_POST["id"] ?? 0), $TutorId);
    header("Location: Courses.php");
    exit();
}

$Title = $Subject = $Description = "";
$TitleError = $SubjectError = $DescriptionError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["add"])) {
    $Title = trim($_POST["courseTitle"] ?? "");
    $Subject = $_POST["courseSubject"] ?? "";
    $Description = trim($_POST["courseDescription"] ?? "");

    if ($Title == "") {
        $TitleError = "Please enter course title";
    } else if (strlen($Title) < 3 || strlen($Title) > 150) {
        $TitleError = "Title must be 3 to 150 characters";
    }
    if (!in_array($Subject, $Subjects, true)) {
        $SubjectError = "Please select subject";
    }
    if ($Description == "") {
        $DescriptionError = "Please enter description";
    }

    if ($TitleError == "" && $SubjectError == "" && $DescriptionError == "") {
        if ($db->addCourse($TutorId, $Title, $Subject, $Description)) {
            header("Location: Courses.php?added=1");
            exit();
        }
        $Message = "Could not add the course. Please try again.";
    } else {
        $Message = "Please correct the errors above.";
    }
}

if (isset($_GET["added"])) {
    $Message = "Course added successfully.";
}

$Courses = $db->getCourses($TutorId);
