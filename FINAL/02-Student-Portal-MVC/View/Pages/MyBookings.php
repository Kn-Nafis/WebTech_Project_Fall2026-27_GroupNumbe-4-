<?php
require_once __DIR__ . "/../../Controller/BookingController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>My Bookings | LearnMate Student</title>
    <link href="../Design/student.css" rel="stylesheet" />
  </head>
  <body data-page="my-bookings">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="" href="BrowseTutors.php"> Browse Tutors </a>
        <a class="active" href="MyBookings.php"> My Bookings </a>
        <a class="" href="MyCourses.php"> My Courses </a>
        <a class="" href="LearningProgress.php"> Learning Progress </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>My Bookings</h1>
        <p>Track your session requests and cancel the ones you no longer need.</p>
      </section>
      <p class="message"><?php echo htmlspecialchars($Message); ?></p>
      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Tutor</th>
                <th>Topic</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="bookingRows">
              <?php foreach ($Bookings as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["tutor_name"]); ?><br /><small><?php echo htmlspecialchars($ROW["tutor_email"]); ?></small></td>
                <td><?php echo htmlspecialchars($ROW["topic"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["status"]); ?></td>
                <td>
                  <?php if ($ROW["status"] == "Pending" || $ROW["status"] == "Accepted") { ?>
                  <form method="post" action="" onsubmit="return confirm('Cancel this booking?');"><input type="hidden" name="id" value="<?php echo (int) $ROW['id']; ?>" /><button type="submit" name="cancel">Cancel</button></form>
                  <?php } ?>
                </td>
              </tr>
              <?php } ?>
              <?php if (empty($Bookings)) { ?>
              <tr><td colspan="5">No bookings yet.</td></tr>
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
