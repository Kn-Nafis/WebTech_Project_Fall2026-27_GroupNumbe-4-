<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["cancel"])) {
    $db->cancelBooking((int) ($_POST["id"] ?? 0), $StudentId);
    header("Location: MyBookings.php");
    exit();
}

$Bookings = $db->getBookings($StudentId);
$Message = isset($_GET["booked"]) ? "Booking request sent to the tutor." : "";
