<?php
session_start();
// log out of the student portal (and the linked tutor session, if any)
unset($_SESSION["student_logged_in"], $_SESSION["student_id"], $_SESSION["student_name"]);
unset($_SESSION["tutor_logged_in"], $_SESSION["tutor_id"], $_SESSION["tutor_name"]);
header("Location: Login.php");
exit();
