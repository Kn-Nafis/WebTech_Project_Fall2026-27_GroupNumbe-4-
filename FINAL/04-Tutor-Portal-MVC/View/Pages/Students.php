<?php
require_once __DIR__ . "/../../Controller/StudentController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Students | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
  </head>
  <body data-page="students">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="" href="Courses.php"> Courses </a>
        <a class="" href="Sessions.php"> Sessions </a>
        <a class="" href="Availability.php"> Availability </a>
        <a class="active" href="Students.php"> Students </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>My Students</h1>
        <p>Students enrolled in your courses and their progress.</p>
      </section>
      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Student</th>
                <th>Email</th>
                <th>Course</th>
                <th>Progress</th>
              </tr>
            </thead>
            <tbody id="studentsRows">
              <?php foreach ($Students as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["name"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["email"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["title"]); ?></td>
                <td><?php echo (int) $ROW["progress"]; ?>%</td>
              </tr>
              <?php } ?>
              <?php if (empty($Students)) { ?>
              <tr><td colspan="4">No students have enrolled yet.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Tutor Portal
    </footer>
  </body>
</html>
