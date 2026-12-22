<?php
require_once __DIR__ . "/../../Controller/ProgressController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Learning Progress | LearnMate Student</title>
    <link href="../Design/student.css" rel="stylesheet" />
  </head>
  <body data-page="learning-progress">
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
        <a class="" href="MyCourses.php"> My Courses </a>
        <a class="active" href="LearningProgress.php"> Learning Progress </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Learning Progress</h1>
        <p>Update your progress as you finish each part of a course.</p>
      </section>
      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Course</th>
                <th>Tutor</th>
                <th>Progress</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="progressRows">
              <?php foreach ($Progress as $P) { ?>
              <tr>
                <td><?php echo htmlspecialchars($P["title"]); ?></td>
                <td><?php echo htmlspecialchars($P["tutor_name"]); ?></td>
                <td><?php echo (int) $P["progress"]; ?>%</td>
                <td>
                  <?php if ($P["progress"] < 100) { ?>
                  <form method="post" action=""><input type="hidden" name="id" value="<?php echo (int) $P['id']; ?>" /><button type="submit" name="addProgress">+10%</button></form>
                  <?php } else { ?>
                  Completed
                  <?php } ?>
                </td>
              </tr>
              <?php } ?>
              <?php if (empty($Progress)) { ?>
              <tr><td colspan="4">Enroll in a course to track progress.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Student Portal
    </footer>
  </body>
</html>
