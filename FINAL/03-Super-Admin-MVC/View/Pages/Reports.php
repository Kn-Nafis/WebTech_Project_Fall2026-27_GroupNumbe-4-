<?php
require_once __DIR__ . "/../../Controller/ReportController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Reports | LearnMate Admin</title>
    <link href="../Design/admin.css" rel="stylesheet" />
  </head>
  <body data-page="reports">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="" href="UserManagement.php"> Manage Users </a>
        <a class="" href="TutorVerification.php"> Tutor Verification </a>
        <a class="" href="CourseManagement.php"> Manage Courses </a>
        <a class="" href="BookingManagement.php"> Manage Bookings </a>
        <a class="active" href="Reports.php"> Reports </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Reports &amp; Analytics</h1>
        <p>
          Live totals from the LearnMate database.
        </p>
      </section>
      <section class="card">
        <h2>LearnMate Overview</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Category</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($Report as $Label => $Total) { ?>
              <tr>
                <td><?php echo htmlspecialchars($Label); ?></td>
                <td><?php echo (int) $Total; ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        <br />
        <a class="btn" href="Reports.php">Refresh Report</a>
      </section>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Admin Portal
    </footer>
  </body>
</html>
