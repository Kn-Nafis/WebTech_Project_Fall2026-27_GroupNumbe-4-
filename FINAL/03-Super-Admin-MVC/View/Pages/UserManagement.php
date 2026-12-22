<?php
require_once __DIR__ . "/../../Controller/UserController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>User Management | LearnMate Admin</title>
    <link href="../Design/admin.css" rel="stylesheet" />
  </head>
  <body data-page="user-management">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="active" href="UserManagement.php"> Manage Users </a>
        <a class="" href="TutorVerification.php"> Tutor Verification </a>
        <a class="" href="CourseManagement.php"> Manage Courses </a>
        <a class="" href="BookingManagement.php"> Manage Bookings </a>
        <a class="" href="Reports.php"> Reports </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Manage Users</h1>
        <p>
          View all registered students and remove an account.
        </p>
      </section>
      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Interest</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($Students as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["name"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["email"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["interest"] ?? ""); ?></td>
                <td><form method="post" action="" onsubmit="return confirm('Remove this student?');"><input type="hidden" name="id" value="<?php echo (int) $ROW['id']; ?>" /><button type="submit" name="remove">Remove</button></form></td>
              </tr>
              <?php } ?>
              <?php if (empty($Students)) { ?>
              <tr><td colspan="4">No students found.</td></tr>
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
