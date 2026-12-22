<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Register | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
    <script src="../JS/CheckEmail.js"></script>
  </head>
  <body data-page="register">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a href="Registration.php"> Register </a>
        <a href="Login.php"> Login </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>Tutor Registration</h1>
        <p>Create a tutor account. Already a Student? Use Become a Tutor on the Student Dashboard instead.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="fullName"> Full Name </label>
        <input id="fullName" name="fullName" type="text" value="<?php echo htmlspecialchars($Name); ?>" />
        <p class="error" id="fullNameError"><?php echo htmlspecialchars($NameError); ?></p>
        <label for="email"> Email </label>
        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email); ?>" oninput="CheckEmail()" />
        <p class="error" id="emailError"><?php echo htmlspecialchars($EmailError); ?></p>
        <label for="password"> Password </label>
        <input id="password" name="password" type="password" />
        <p class="error" id="passwordError"><?php echo htmlspecialchars($PasswordError); ?></p>
        <label for="confirmPassword"> Confirm Password </label>
        <input id="confirmPassword" name="confirmPassword" type="password" />
        <p class="error" id="confirmPasswordError"><?php echo htmlspecialchars($ConfirmError); ?></p>
        <label for="subject"> Expert Subject </label>
        <select id="subject" name="subject">
          <option value="">Select Expert Subject</option>
          <?php foreach ($Subjects as $O) { ?>
          <option value="<?php echo htmlspecialchars($O); ?>" <?php if ($Subject == $O) echo "selected"; ?>><?php echo htmlspecialchars($O); ?></option>
          <?php } ?>
        </select>
        <p class="error" id="subjectError"><?php echo htmlspecialchars($SubjectError); ?></p>
        <label for="rate"> Hourly Rate (BDT) </label>
        <input id="rate" name="rate" min="100" type="number" value="<?php echo htmlspecialchars($Rate); ?>" />
        <p class="error" id="rateError"><?php echo htmlspecialchars($RateError); ?></p>
        <label>
          <input id="terms" name="terms" type="checkbox" <?php if (isset($_POST["terms"])) echo "checked"; ?> />
          I agree to the project terms
        </label>
        <p class="error" id="termsError"><?php echo htmlspecialchars($TermsError); ?></p>
        <button type="submit">Register</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
      <p>
        Already registered?
        <a href="Login.php"> Tutor Login </a>
      </p>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Tutor Portal
    </footer>
  </body>
</html>
