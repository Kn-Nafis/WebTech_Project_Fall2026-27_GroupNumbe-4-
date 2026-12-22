<?php
require_once __DIR__ . "/../../Controller/ProfileController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>My Profile | LearnMate Student</title>
    <link href="../Design/student.css" rel="stylesheet" />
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
        <a class="" href="BrowseTutors.php"> Browse Tutors </a>
        <a class="" href="MyBookings.php"> My Bookings </a>
        <a class="" href="MyCourses.php"> My Courses </a>
        <a class="" href="LearningProgress.php"> Learning Progress </a>
        <a class="active" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>My Profile</h1>
        <p>Update your name and learning interest.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="email"> Email (cannot be changed) </label>
        <input id="email" type="email" value="<?php echo htmlspecialchars($User["email"]); ?>" disabled />
        <label for="fullName"> Full Name </label>
        <input id="fullName" name="fullName" type="text" value="<?php echo htmlspecialchars($Name); ?>" />
        <p class="error" id="fullNameError"><?php echo htmlspecialchars($NameError); ?></p>
        <label for="interest"> Learning Interest </label>
        <select id="interest" name="interest">
          <option value="">Select Learning Interest</option>
          <?php foreach ($Interests as $O) { ?>
          <option value="<?php echo htmlspecialchars($O); ?>" <?php if ($Interest == $O) echo "selected"; ?>><?php echo htmlspecialchars($O); ?></option>
          <?php } ?>
        </select>
        <p class="error" id="detailError"><?php echo htmlspecialchars($InterestError); ?></p>
        <button type="submit">Save Changes</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Student Portal
    </footer>
  </body>
</html>
