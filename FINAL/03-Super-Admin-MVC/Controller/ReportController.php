<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

$Report = [
    "Students"         => $db->countRows("users", "role = 'student'"),
    "Tutors"           => $db->countRows("tutors"),
    "Approved Tutors"  => $db->countRows("tutors", "status = 'Approved'"),
    "Pending Tutors"   => $db->countRows("tutors", "status = 'Pending'"),
    "Courses"          => $db->countRows("courses"),
    "Bookings"         => $db->countRows("bookings"),
];

