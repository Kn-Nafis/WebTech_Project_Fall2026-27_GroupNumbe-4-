<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    if (isset($_POST["accept"])) {
        $db->setSessionStatus($id, $TutorId, "Accepted");
    } else if (isset($_POST["reject"])) {
        $db->setSessionStatus($id, $TutorId, "Rejected");
    }
    header("Location: Sessions.php");
    exit();
}

$Sessions = $db->getSessions($TutorId);
