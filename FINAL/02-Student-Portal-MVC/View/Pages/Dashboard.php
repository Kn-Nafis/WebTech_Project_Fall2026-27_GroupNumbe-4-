<?php
require_once __DIR__ . "/../../Controller/DashboardController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dashboard | LearnMate Student</title>
    <link href="../Design/student.css" rel="stylesheet" />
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
        <a class="" href="BrowseTutors.php"> Browse Tutors </a>
        <a class="" href="MyBookings.php"> My Bookings </a>
        <a class="" href="MyCourses.php"> My Courses </a>
        <a class="" href="LearningProgress.php"> Learning Progress </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>
          Welcome,
          <span id="welcomeName"><?php echo htmlspecialchars($StudentName); ?></span>
          !
        </h1>
        <p>Browse tutors, request sessions and track your learning, all within LearnMate.</p>
      </section>
      <div class="grid">
        <section class="card">
          <img alt="Tutor illustration" src="../Assets/tutor-illustration.png" />
          <h2>Find a tutor</h2>
          <p>Choose Mathematics, English, Physics or Programming.</p>
          <a class="btn" href="BrowseTutors.php"> Browse Tutors </a>
        </section>
        <section class="card">
          <img alt="Sessions" src="../Assets/session-illustration.png" />
          <h2>My Bookings</h2>
          <p id="bookingCount">Total bookings: <?php echo (int) $BookingCount; ?></p>
          <a class="btn" href="MyBookings.php"> Open Bookings </a>
        </section>
        <section class="card">
          <img alt="Study" src="../Assets/study-illustration.png" />
          <h2>My Courses</h2>
          <p>Explore tutor-created learning courses.</p>
          <a class="btn" href="MyCourses.php"> View Courses </a>
        </section>
      </div>
      <section class="card" id="becomeTutorBox">
        <h2>Become a Tutor (keep your Student role)</h2>
        <p>You can learn as a student and teach other students too. An admin must approve your application.</p>
        <p class="message" id="tutorApplicationStatus"><?php echo htmlspecialchars($Message); ?></p>
        <?php if ($Application) { ?>
          <p>
            Your tutor application: <strong><?php echo htmlspecialchars($Application["subject"]); ?></strong>
            at <?php echo htmlspecialchars($Application["hourly_rate"]); ?> BDT/hour &mdash;
            status: <strong><?php echo htmlspecialchars($Application["status"]); ?></strong>
          </p>
          <?php if ($Application["status"] == "Approved") { ?>
          <p><a class="btn" href="../../../04-Tutor-Portal-MVC/View/Pages/Dashboard.php"> Switch to Tutor Dashboard </a></p>
          <?php } ?>
        <?php } else { ?>
        <form method="post" action="" novalidate>
          <label for="teachSubject"> Subject you want to teach </label>
          <select id="teachSubject" name="teachSubject">
            <option value="">Select a subject</option>
            <?php foreach ($Subjects as $O) { ?>
            <option value="<?php echo htmlspecialchars($O); ?>" <?php if ($TeachSubject == $O) echo "selected"; ?>><?php echo htmlspecialchars($O); ?></option>
            <?php } ?>
          </select>
          <p class="error" id="teachSubjectError"><?php echo htmlspecialchars($SubjectError); ?></p>
          <label for="teachRate"> Hourly Rate (BDT) </label>
          <input id="teachRate" name="teachRate" min="100" type="number" value="<?php echo htmlspecialchars($TeachRate); ?>" />
          <p class="error" id="teachRateError"><?php echo htmlspecialchars($RateError); ?></p>
          <button type="submit" name="apply">Apply to Become a Tutor</button>
        </form>
        <?php } ?>
      </section>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Student Portal
    </footer>
  </body>
</html>
