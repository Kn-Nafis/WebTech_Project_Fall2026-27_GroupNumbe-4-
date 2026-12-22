<?php
require_once __DIR__ . "/../Model/db.php";

const ADMIN_ACCESS_CODE = "LMADMIN2026";

function validateName(string $Name): string
{
    if ($Name == "") {
        return "* Please enter your name";
    }
    if (strlen($Name) < 3) {
        return "Name must have at least 3 characters";
    }
    return "";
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

function validateConfirmPassword(string $Password, string $Confirm): string
{
    if ($Confirm == "") {
        return "* Please confirm your password";
    }
    if ($Password != $Confirm) {
        return "Passwords do not match";
    }
    return "";
}

function validateAccessCode(string $Code): string
{
    if ($Code != ADMIN_ACCESS_CODE) {
        return "Incorrect admin access code";
    }
    return "";
}

$Name = $Email = $Password = $Confirm = $AccessCode = "";
$NameError = $EmailError = $PasswordError = $ConfirmError = $AccessCodeError = $TermsError = "";
$Message = "";

// AJAX: check if email is already registered
if (isset($_POST["checkEmail"])) {
    $Email = trim($_POST["email"] ?? "");
    $EmailError = validateEmail($Email);
    if ($EmailError == "") {
        $db = new Database();
        if ($db->emailExist($Email)) {
            $EmailError = "Email Already Registered";
        }
    }
    echo $EmailError == "" ? "<span class='success'> Email Available </span>" : htmlspecialchars($EmailError);
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["fullName"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Confirm = $_POST["confirmPassword"] ?? "";
    $AccessCode = trim($_POST["accessCode"] ?? "");
    $Terms = isset($_POST["terms"]);

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);
    $ConfirmError = validateConfirmPassword($Password, $Confirm);
    $AccessCodeError = validateAccessCode($AccessCode);
    $TermsError = $Terms ? "" : "* Please agree to the terms";

    if ($NameError == "" && $EmailError == "" && $PasswordError == "" && $ConfirmError == ""
        && $AccessCodeError == "" && $TermsError == "") {
        $db = new Database();
        if ($db->emailExist($Email)) {
            $EmailError = "Email Already Registered";
            $Message = "Please correct the errors above.";
        } else if ($db->createAdmin($Name, $Email, $Password)) {
            header("Location: Login.php");
            exit();
        } else {
            $Message = "Registration failed. Please try again.";
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
