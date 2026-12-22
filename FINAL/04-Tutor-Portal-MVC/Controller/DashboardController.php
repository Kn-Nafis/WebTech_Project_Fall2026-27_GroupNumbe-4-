<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$Profile = $db->getProfile($TutorId);
$PendingSessions = $db->countPendingSessions($TutorId);
// a student who became a tutor still has a student account
$IsAlsoStudent = ($Profile["role"] == "student");
