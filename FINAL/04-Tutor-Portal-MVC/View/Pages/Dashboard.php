<?php
require_once __DIR__ . "/../../Controller/DashboardController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dashboard | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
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
        <a class="" href="Courses.php"> Courses </a>
        <a class="" href="Sessions.php"> Sessions </a>
        <a class="" href="Availability.php"> Availability </a>
        <a class="" href="Students.php"> Students </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>
          Tutor Dashboard:
          <span id="welcomeName"><?php echo htmlspecialchars($TutorName); ?></span>
        </h1>
        <p>Manage your lessons, course catalog and student bookings.</p>
      </section>
      <div class="grid">
        <section class="card">
          <img alt="Courses" src="../Assets/tutor-courses.png" />
          <h2>Courses</h2>
          <a class="btn" href="Courses.php"> Manage Courses </a>
        </section>
        <section class="card">
          <img alt="Sessions" src="../Assets/tutor-sessions.png" />
          <h2>Session Requests</h2>
          <p>Pending requests: <?php echo (int) $PendingSessions; ?></p>
          <a class="btn" href="Sessions.php"> Manage Sessions </a>
        </section>
        <section class="card">
          <img alt="Availability" src="../Assets/availability.png" />
          <h2>Availability</h2>
          <a class="btn" href="Availability.php"> Set Availability </a>
        </section>
      </div>
      <?php if ($IsAlsoStudent) { ?>
      <section class="card" id="studentSwitchBox">
        <h2>You are also a Student</h2>
        <p>Use your student dashboard to book tutors and continue your own studies.</p>
        <a class="btn" href="../../../02-Student-Portal-MVC/View/Pages/Dashboard.php"> Switch to Student Dashboard </a>
      </section>
      <?php } ?>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Tutor Portal
    </footer>
  </body>
</html>
