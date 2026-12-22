<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["delete"])) {
    $db->deleteSlot((int) ($_POST["id"] ?? 0), $TutorId);
    header("Location: Availability.php");
    exit();
}

$Day = $Start = $End = "";
$DayError = $StartError = $EndError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["save"])) {
    $Day = $_POST["day"] ?? "";
    $Start = $_POST["startTime"] ?? "";
    $End = $_POST["endTime"] ?? "";

    if (!in_array($Day, $Days, true)) {
        $DayError = "Please select a day";
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $Start)) {
        $StartError = "Please enter start time";
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $End) || $End <= $Start) {
        $EndError = "End time must be after start time";
    }

    if ($DayError == "" && $StartError == "" && $EndError == "") {
        if ($db->addSlot($TutorId, $Day, $Start . ":00", $End . ":00")) {
            header("Location: Availability.php?saved=1");
            exit();
        }
        $Message = "Could not save the time slot.";
    } else {
        $Message = "Please correct the errors above.";
    }
}

if (isset($_GET["saved"])) {
    $Message = "Availability saved.";
}

$Slots = $db->getSlots($TutorId);
