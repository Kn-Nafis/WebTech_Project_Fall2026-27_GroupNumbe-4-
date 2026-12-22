<?php
session_start();
// log out of the tutor portal (and the linked student session, if any)
unset($_SESSION["tutor_logged_in"], $_SESSION["tutor_id"], $_SESSION["tutor_name"]);
unset($_SESSION["student_logged_in"], $_SESSION["student_id"], $_SESSION["student_name"]);
header("Location: Login.php");
exit();
