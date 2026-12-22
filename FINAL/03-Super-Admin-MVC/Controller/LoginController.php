<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

// already logged in -> go to dashboard
if (!empty($_SESSION["loged_in"])) {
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
$Password = "";
$EmailError = "";
$PasswordError = "";
$Message = "";

// check remember me clicked or not
$Remember = false;
if (isset($_COOKIE["remember_admin"])) {
    $Email = $_COOKIE["remember_admin"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError == "" && $PasswordError == "") {
        $db = new Database();
        $admin = $db->loginAdmin($Email, $Password);

        if ($admin) {
            session_regenerate_id(true);
            if ($Remember) {
                setcookie("remember_admin", $Email, [
                    "expires"  => time() + 3600,
                    "path"     => "/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);
            } else {
                setcookie("remember_admin", "", time() - 3600, "/");
            }
            $_SESSION["loged_in"] = true;
            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["name"] = $admin["name"];
            $_SESSION["email"] = $admin["email"];
            header("Location: Dashboard.php");
            exit();
        } else {
            $Message = "Invalid email or password";
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
