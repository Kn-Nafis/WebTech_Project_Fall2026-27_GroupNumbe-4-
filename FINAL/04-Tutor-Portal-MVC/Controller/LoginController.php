<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (!empty($_SESSION["tutor_logged_in"])) {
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
if (isset($_COOKIE["remember_tutor"])) {
    $Email = $_COOKIE["remember_tutor"];
    $Remember = true;
}

if (isset($_GET["registered"])) {
    $Message = "Registration successful. An admin must approve your account before you can log in.";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError == "" && $PasswordError == "") {
        $db = new Database();
        $tutor = $db->findTutorByEmail($Email);

        if (!$tutor || !password_verify($Password, $tutor["password"])) {
            $Message = "Invalid email or password";
        } else if ($tutor["status"] != "Approved") {
            $Message = "Your tutor account is still waiting for admin approval.";
        } else {
            session_regenerate_id(true);
            if ($Remember) {
                setcookie("remember_tutor", $Email, [
                    "expires"  => time() + 3600,
                    "path"     => "/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);
            } else {
                setcookie("remember_tutor", "", time() - 3600, "/");
            }
            $_SESSION["tutor_logged_in"] = true;
            $_SESSION["tutor_id"] = $tutor["id"];
            $_SESSION["tutor_name"] = $tutor["name"];
            // a student who became a tutor can switch to the student portal without a second login
            if ($tutor["role"] == "student") {
                $_SESSION["student_logged_in"] = true;
                $_SESSION["student_id"] = $tutor["id"];
                $_SESSION["student_name"] = $tutor["name"];
            }
            header("Location: Dashboard.php");
            exit();
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
