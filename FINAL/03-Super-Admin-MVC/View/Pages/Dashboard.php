<?php
require_once __DIR__ . "/../../Controller/DashboardController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dashboard | LearnMate Admin</title>
    <link href="../Design/admin.css" rel="stylesheet" />
  </head>
  <body data-page="dashboard">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="active" href="Dashboard.php"> Dashboard </a>
        <a class="" href="UserManagement.php"> Manage Users </a>
        <a class="" href="TutorVerification.php"> Tutor Verification </a>
        <a class="" href="CourseManagement.php"> Manage Courses </a>
        <a class="" href="BookingManagement.php"> Manage Bookings </a>
        <a class="" href="Reports.php"> Reports </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>
          Admin Dashboard:
          <span id="welcomeName"><?php echo htmlspecialchars($AdminName); ?></span>
        </h1>
        <p>Manage users, approve tutors, review courses and bookings.</p>
      </section>
      <div class="grid">
        <section class="card">
          <img alt="User management" src="../Assets/user-management.png" />
          <h2>Users</h2>
          <p id="userCount">Total students: <?php echo (int) $StudentCount; ?></p>
          <a class="btn" href="UserManagement.php"> Open Users </a>
        </section>
        <section class="card">
          <img alt="Tutor verification" src="../Assets/tutor-verification.png" />
          <h2>Verification</h2>
          <a class="btn" href="TutorVerification.php"> Review Tutors </a>
        </section>
        <section class="card">
          <img alt="Reports" src="../Assets/reports-analytics.png" />
          <h2>Reports</h2>
          <a class="btn" href="Reports.php"> View Reports </a>
        </section>
      </div>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Admin Portal
    </footer>
  </body>
</html>
