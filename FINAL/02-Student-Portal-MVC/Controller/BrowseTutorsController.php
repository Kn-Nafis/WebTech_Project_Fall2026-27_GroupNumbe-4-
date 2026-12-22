<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Tutors = $db->getApprovedTutors($StudentId);

$TutorId = "";
$Topic = "";
$SessionDate = "";
$TutorError = "";
$TopicError = "";
$DateError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $TutorId = (int) ($_POST["tutorId"] ?? 0);
    $Topic = trim($_POST["topic"] ?? "");
    $SessionDate = $_POST["sessionDate"] ?? "";

    $ValidIds = array_map(fn($t) => (int) $t["id"], $Tutors);
    if (!in_array($TutorId, $ValidIds, true)) {
        $TutorError = "Please choose a tutor";
    }
    if ($Topic == "") {
        $TopicError = "Please enter a topic";
    } else if (strlen($Topic) > 150) {
        $TopicError = "Topic is too long";
    }
    $Parsed = DateTime::createFromFormat("Y-m-d", $SessionDate);
    if (!$Parsed || $Parsed->format("Y-m-d") != $SessionDate) {
        $DateError = "Please choose a date";
    } else if ($SessionDate < date("Y-m-d")) {
        $DateError = "Date cannot be in the past";
    }

    if ($TutorError == "" && $TopicError == "" && $DateError == "") {
        if ($db->createBooking($StudentId, $TutorId, $Topic, $SessionDate)) {
            header("Location: MyBookings.php?booked=1");
            exit();
        }
        $Message = "Booking failed. Please try again.";
    } else {
        $Message = "Please correct the errors above.";
    }
}
