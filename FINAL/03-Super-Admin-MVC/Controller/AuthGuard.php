<?php
session_start();

if (empty($_SESSION["loged_in"])) {
    header("Location: Login.php");
    exit();
}

$AdminName = $_SESSION["name"] ?? "Administrator";
