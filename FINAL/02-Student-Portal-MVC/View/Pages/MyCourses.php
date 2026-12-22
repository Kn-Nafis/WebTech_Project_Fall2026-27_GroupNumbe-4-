<?php
require_once __DIR__ . "/../../Controller/CourseController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>My Courses | LearnMate Student</title>
    <link href="../Design/student.css" rel="stylesheet" />
  </head>
  <body data-page="my-courses">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="" href="BrowseTutors.php"> Browse Tutors </a>
        <a class="" href="MyBookings.php"> My Bookings </a>
        <a class="active" href="MyCourses.php"> My Courses </a>
        <a class="" href="LearningProgress.php"> Learning Progress </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>My Courses</h1>
        <p>Explore tutor-created courses and enroll in the ones you like.</p>
      </section>
      <section class="card">
        <div class="grid" id="courseList">
          <?php foreach ($Courses as $C) { ?>
          <div class="card">
            <h3><?php echo htmlspecialchars($C["title"]); ?></h3>
            <p><?php echo htmlspecialchars($C["subject"]); ?> &mdash; <?php echo htmlspecialchars($C["tutor_name"]); ?></p>
            <p><?php echo htmlspecialchars($C["description"] ?? ""); ?></p>
            <?php if ($C["enrolled"] > 0) { ?>
            <p><strong>Enrolled</strong></p>
            <?php } else { ?>
            <form method="post" action=""><input type="hidden" name="id" value="<?php echo (int) $C['id']; ?>" /><button type="submit" name="enroll">Enroll</button></form>
            <?php } ?>
          </div>
          <?php } ?>
          <?php if (empty($Courses)) { ?>
          <p>No courses available yet.</p>
          <?php } ?>
        </div>
      </section>
      <section class="card">
        <h2>My Enrollments</h2>
        <div id="enrollList">
          <?php foreach ($Enrollments as $E) { ?>
          <p><?php echo htmlspecialchars($E["title"]); ?> &mdash; <?php echo (int) $E["progress"]; ?>% complete</p>
          <?php } ?>
          <?php if (empty($Enrollments)) { ?>
          <p>You have not enrolled in any course yet.</p>
          <?php } ?>
        </div>
      </section>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Student Portal
    </footer>
  </body>
</html>
