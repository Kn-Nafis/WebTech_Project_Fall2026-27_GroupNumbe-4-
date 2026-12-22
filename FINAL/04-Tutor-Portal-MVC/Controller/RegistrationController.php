<?php
require_once __DIR__ . "/../Model/db.php";

$Subjects = ["Mathematics", "English", "Physics", "Programming"];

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

function validateSubject(string $Subject, array $Allowed): string
{
    if ($Subject == "") {
        return "* Please select your expert subject";
    }
    if (!in_array($Subject, $Allowed, true)) {
        return "Please choose a valid subject";
    }
    return "";
}

function validateRate(string $Rate): string
{
    if ($Rate == "") {
        return "* Please enter your hourly rate";
    }
    if (!is_numeric($Rate) || (float) $Rate < 100) {
        return "Hourly rate must be at least 100 BDT";
    }
    return "";
}

$Name = $Email = $Password = $Confirm = $Subject = $Rate = "";
$NameError = $EmailError = $PasswordError = $ConfirmError = $SubjectError = $RateError = $TermsError = "";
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
    $Subject = $_POST["subject"] ?? "";
    $Rate = trim($_POST["rate"] ?? "");
    $Terms = isset($_POST["terms"]);

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);
    $ConfirmError = validateConfirmPassword($Password, $Confirm);
    $SubjectError = validateSubject($Subject, $Subjects);
    $RateError = validateRate($Rate);
    $TermsError = $Terms ? "" : "* Please agree to the terms";

    if ($NameError == "" && $EmailError == "" && $PasswordError == "" && $ConfirmError == ""
        && $SubjectError == "" && $RateError == "" && $TermsError == "") {
        $db = new Database();
        if ($db->emailExist($Email)) {
            $EmailError = "Email Already Registered";
            $Message = "Please correct the errors above.";
        } else if ($db->createTutor($Name, $Email, $Password, $Subject, (float) $Rate)) {
            header("Location: Login.php?registered=1");
            exit();
        } else {
            $Message = "Registration failed. Please try again.";
        }
    } else {
        $Message = "Please correct the errors above.";
    }
}
