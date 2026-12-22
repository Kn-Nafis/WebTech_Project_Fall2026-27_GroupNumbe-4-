<?php
require_once __DIR__ . "/../../Controller/BrowseTutorsController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Browse Tutors | LearnMate Student</title>
    <link href="../Design/student.css" rel="stylesheet" />
  </head>
  <body data-page="browse-tutors">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="active" href="BrowseTutors.php"> Browse Tutors </a>
        <a class="" href="MyBookings.php"> My Bookings </a>
        <a class="" href="MyCourses.php"> My Courses </a>
        <a class="" href="LearningProgress.php"> Learning Progress </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Browse Tutors</h1>
        <p>Choose a tutor, then submit a booking request.</p>
      </section>
      <section class="card">
        <h2>Available Tutors</h2>
        <div class="grid" id="tutorList">
          <?php foreach ($Tutors as $T) { ?>
          <div class="card">
            <h3><?php echo htmlspecialchars($T["name"]); ?></h3>
            <p><?php echo htmlspecialchars($T["subject"]); ?></p>
            <p><?php echo htmlspecialchars(number_format((float) $T["hourly_rate"], 0)); ?> BDT/hour</p>
          </div>
          <?php } ?>
          <?php if (empty($Tutors)) { ?>
          <p>No approved tutors yet.</p>
          <?php } ?>
        </div>
      </section>
      <section class="hero">
        <h1>Request a Session</h1>
        <p>Choose the tutor and date for your lesson.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="tutorId"> Tutor </label>
        <select id="tutorId" name="tutorId">
          <option value="">Select Tutor</option>
          <?php foreach ($Tutors as $T) { ?>
          <option value="<?php echo (int) $T["id"]; ?>" <?php if ($TutorId == $T["id"]) echo "selected"; ?>><?php echo htmlspecialchars($T["name"] . " (" . $T["subject"] . ")"); ?></option>
          <?php } ?>
        </select>
        <p class="error" id="tutorEmailError"><?php echo htmlspecialchars($TutorError); ?></p>
        <label for="topic"> Topic </label>
        <input id="topic" name="topic" type="text" value="<?php echo htmlspecialchars($Topic); ?>" />
        <p class="error" id="topicError"><?php echo htmlspecialchars($TopicError); ?></p>
        <label for="sessionDate"> Preferred Date </label>
        <input id="sessionDate" name="sessionDate" type="date" min="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($SessionDate); ?>" />
        <p class="error" id="sessionDateError"><?php echo htmlspecialchars($DateError); ?></p>
        <button type="submit">Request Booking</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Student Portal
    </footer>
  </body>
</html>
