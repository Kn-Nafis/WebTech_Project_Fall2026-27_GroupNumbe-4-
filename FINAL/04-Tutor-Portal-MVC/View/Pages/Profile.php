<?php
require_once __DIR__ . "/../../Controller/ProfileController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>My Profile | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
  </head>
  <body data-page="profile">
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
        <a class="" href="Students.php"> Students </a>
        <a class="active" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>My Profile</h1>
        <p>Update your name, expert subject and hourly rate.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="email"> Email (cannot be changed) </label>
        <input id="email" type="email" value="<?php echo htmlspecialchars($Profile["email"]); ?>" disabled />
        <label for="fullName"> Full Name </label>
        <input id="fullName" name="fullName" type="text" value="<?php echo htmlspecialchars($Name); ?>" />
        <p class="error" id="fullNameError"><?php echo htmlspecialchars($NameError); ?></p>
        <label for="subject"> Expert Subject </label>
        <select id="subject" name="subject">
          <option value="">Select Expert Subject</option>
          <?php foreach ($Subjects as $O) { ?>
          <option value="<?php echo htmlspecialchars($O); ?>" <?php if ($Subject == $O) echo "selected"; ?>><?php echo htmlspecialchars($O); ?></option>
          <?php } ?>
        </select>
        <p class="error" id="detailError"><?php echo htmlspecialchars($SubjectError); ?></p>
        <label for="rate"> Hourly Rate (BDT) </label>
        <input id="rate" name="rate" min="100" type="number" value="<?php echo htmlspecialchars($Rate); ?>" />
        <p class="error" id="rateError"><?php echo htmlspecialchars($RateError); ?></p>
        <button type="submit">Save Changes</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Tutor Portal
    </footer>
  </body>
</html>
