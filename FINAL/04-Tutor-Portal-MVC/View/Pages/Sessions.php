<?php
require_once __DIR__ . "/../../Controller/SessionController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Sessions | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
  </head>
  <body data-page="sessions">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="" href="Courses.php"> Courses </a>
        <a class="active" href="Sessions.php"> Sessions </a>
        <a class="" href="Availability.php"> Availability </a>
        <a class="" href="Students.php"> Students </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Session Requests</h1>
        <p>Accept or reject the sessions students have requested.</p>
      </section>
      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Student</th>
                <th>Topic</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="sessionRows">
              <?php foreach ($Sessions as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["student_name"]); ?><br /><small><?php echo htmlspecialchars($ROW["student_email"]); ?></small></td>
                <td><?php echo htmlspecialchars($ROW["topic"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["status"]); ?></td>
                <td>
                  <?php if ($ROW["status"] == "Pending") { ?>
                  <form method="post" action=""><input type="hidden" name="id" value="<?php echo (int) $ROW['id']; ?>" /><button type="submit" name="accept">Accept</button> <button type="submit" name="reject">Reject</button></form>
                  <?php } ?>
                </td>
              </tr>
              <?php } ?>
              <?php if (empty($Sessions)) { ?>
              <tr><td colspan="5">No session requests yet.</td></tr>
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
