<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (!empty($_SESSION["student_logged_in"])) {
    header("Location: Dashboard.php");
    exit();
}

function validateEmail(string $Email): string
{
    if ($Email == "") {
        return "* Please enter your email";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address";
    }
    return "";
}

function validatePassword(string $Password): string
{
    if ($Password == "") {
        return "* Please enter your password";
    }
    if (strlen($Password) < 6) {
        return "Password must have at least 6 characters";
    }
    return "";
}

$Email = "";
$EmailError = "";
$PasswordError = "";
$Message = "";

// check remember me clicked or not
$Remember = false;
if (isset($_COOKIE["remember_student"])) {
    $Email = $_COOKIE["remember_student"];
    $Remember = true;
}

if (isset($_GET["registered"])) {
    $Message = "Registration successful. Please log in.";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError == "" && $PasswordError == "") {
        $db = new Database();
        $student = $db->loginStudent($Email, $Password);

        if ($student) {
            session_regenerate_id(true);
            if ($Remember) {
                setcookie("remember_student", $Email, [
                    "expires"  => time() + 3600,
                    "path"     => "/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);
            } else {
                setcookie("remember_student", "", time() - 3600, "/");
            }
            $_SESSION["student_logged_in"] = true;
            $_SESSION["student_id"] = $student["id"];
            $_SESSION["student_name"] = $student["name"];
            // an approved tutor can switch to the tutor portal without a second login
            if ($db->tutorIsApproved($student["id"])) {
                $_SESSION["tutor_logged_in"] = true;
                $_SESSION["tutor_id"] = $student["id"];
                $_SESSION["tutor_name"] = $student["name"];
            }
            header("Location: Dashboard.php");
            exit();
        } else {
            $Message = "Invalid email or password";
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
