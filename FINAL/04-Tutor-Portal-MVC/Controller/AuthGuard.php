<?php
// Include at the top of every page that only a logged-in tutor may open.
session_start();

if (empty($_SESSION["tutor_logged_in"])) {
    header("Location: Login.php");
    exit();
}

$TutorId = (int) $_SESSION["tutor_id"];
$TutorName = $_SESSION["tutor_name"] ?? "Tutor";
