<?php
require_once __DIR__ . "/../../Controller/BookingController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Booking Management | LearnMate Admin</title>
    <link href="../Design/admin.css" rel="stylesheet" />
  </head>
  <body data-page="booking-management">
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
        <a class="active" href="BookingManagement.php"> Manage Bookings </a>
        <a class="" href="Reports.php"> Reports </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Booking Management</h1>
        <p>
          Review all bookings and close completed ones.
        </p>
      </section>
      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Student</th>
                <th>Tutor</th>
                <th>Topic</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($Bookings as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["student_email"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["tutor_email"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["topic"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["status"]); ?></td>
                <td>
                  <?php if ($ROW["status"] != "Closed") { ?>
                  <form method="post" action="" onsubmit="return confirm('Close this booking?');"><input type="hidden" name="id" value="<?php echo (int) $ROW['id']; ?>" /><button type="submit" name="close">Close</button></form>
                  <?php } ?>
                </td>
              </tr>
              <?php } ?>
              <?php if (empty($Bookings)) { ?>
              <tr><td colspan="6">No bookings found.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Admin Portal
    </footer>
  </body>
</html>
