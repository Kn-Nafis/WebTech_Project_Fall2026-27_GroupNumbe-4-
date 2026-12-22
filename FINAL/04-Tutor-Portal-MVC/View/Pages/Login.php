<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
  </head>
  <body data-page="login">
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
        <h1>Tutor Login</h1>
        <p>Log in with your approved tutor account.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="email"> Email </label>
        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email); ?>" />
        <p class="error" id="emailError"><?php echo htmlspecialchars($EmailError); ?></p>
        <label for="password"> Password </label>
        <input id="password" name="password" type="password" />
        <p class="error" id="passwordError"><?php echo htmlspecialchars($PasswordError); ?></p>
        <label>
          <input id="remember" name="remember" type="checkbox" <?php if ($Remember) echo "checked"; ?> />
          Remember me
        </label>
        <button type="submit">Login</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
      <p>
        New here?
        <a href="Registration.php"> Create a tutor account </a>
        .
      </p>
    </main>
    <footer>
      LearnMate &copy; 2026 | Web Technologies Student Project | Tutor Portal
    </footer>
  </body>
</html>
