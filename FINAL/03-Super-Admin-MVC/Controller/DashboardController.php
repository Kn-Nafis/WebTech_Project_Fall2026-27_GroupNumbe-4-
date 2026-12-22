<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../Model/db.php";

$db = new Database();

$StudentCount = $db->countRows("users", "role = 'student'");

