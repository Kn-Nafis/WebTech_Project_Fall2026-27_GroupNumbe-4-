<?php
require_once __DIR__ . "/../../Controller/AvailabilityController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Availability | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
  </head>
  <body data-page="availability">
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
        <a class="active" href="Availability.php"> Availability </a>
        <a class="" href="Students.php"> Students </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Set Availability</h1>
        <p>Choose the days and times when students can book you.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="day"> Day </label>
        <select id="day" name="day">
          <option value="">Select Day</option>
          <?php foreach ($Days as $O) { ?>
          <option value="<?php echo $O; ?>" <?php if ($Day == $O) echo "selected"; ?>><?php echo $O; ?></option>
          <?php } ?>
        </select>
        <p class="error" id="dayError"><?php echo htmlspecialchars($DayError); ?></p>
        <label for="startTime"> Start Time </label>
        <input id="startTime" name="startTime" type="time" value="<?php echo htmlspecialchars($Start); ?>" />
        <p class="error" id="startTimeError"><?php echo htmlspecialchars($StartError); ?></p>
        <label for="endTime"> End Time </label>
        <input id="endTime" name="endTime" type="time" value="<?php echo htmlspecialchars($End); ?>" />
        <p class="error" id="endTimeError"><?php echo htmlspecialchars($EndError); ?></p>
        <button type="submit" name="save">Save Availability</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
      <section class="card">
        <h2>My Availability</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Day</th>
                <th>From</th>
                <th>To</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="availabilityRows">
              <?php foreach ($Slots as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["day_of_week"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["start_time"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["end_time"]); ?></td>
                <td><form method="post" action="" onsubmit="return confirm('Remove this time slot?');"><input type="hidden" name="id" value="<?php echo (int) $ROW['id']; ?>" /><button type="submit" name="delete">Remove</button></form></td>
              </tr>
              <?php } ?>
              <?php if (empty($Slots)) { ?>
              <tr><td colspan="4">No availability set yet.</td></tr>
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
