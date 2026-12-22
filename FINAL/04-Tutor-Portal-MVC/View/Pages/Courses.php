<?php
require_once __DIR__ . "/../../Controller/CourseController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Courses | LearnMate Tutor</title>
    <link href="../Design/tutor.css" rel="stylesheet" />
  </head>
  <body data-page="courses">
    <header>
      <a class="logo" href="../../../index.html">
        Learn
        <span> Mate. </span>
      </a>
      <nav>
        <a href="../../../index.html"> Home </a>
        <a class="" href="Dashboard.php"> Dashboard </a>
        <a class="active" href="Courses.php"> Courses </a>
        <a class="" href="Sessions.php"> Sessions </a>
        <a class="" href="Availability.php"> Availability </a>
        <a class="" href="Students.php"> Students </a>
        <a class="" href="Profile.php"> My Profile </a>
        <a href="Logout.php"> Logout </a>
      </nav>
    </header>
    <main>
      <section class="hero">
        <h1>My Courses</h1>
        <p>Add new courses and manage the ones you already teach.</p>
      </section>
      <section class="hero">
        <h1>Add a Course</h1>
        <p>Give your new course a title, subject and description.</p>
      </section>
      <form class="card" method="post" action="" novalidate>
        <label for="courseTitle"> Course Title </label>
        <input id="courseTitle" name="courseTitle" type="text" value="<?php echo htmlspecialchars($Title); ?>" />
        <p class="error" id="courseTitleError"><?php echo htmlspecialchars($TitleError); ?></p>
        <label for="courseSubject"> Subject </label>
        <select id="courseSubject" name="courseSubject">
          <option value="">Select Subject</option>
          <?php foreach ($Subjects as $O) { ?>
          <option value="<?php echo htmlspecialchars($O); ?>" <?php if ($Subject == $O) echo "selected"; ?>><?php echo htmlspecialchars($O); ?></option>
          <?php } ?>
        </select>
        <p class="error" id="courseSubjectError"><?php echo htmlspecialchars($SubjectError); ?></p>
        <label for="courseDescription"> Description </label>
        <textarea id="courseDescription" name="courseDescription"><?php echo htmlspecialchars($Description); ?></textarea>
        <p class="error" id="courseDescriptionError"><?php echo htmlspecialchars($DescriptionError); ?></p>
        <button type="submit" name="add">Add Course</button>
        <p class="message" id="resultMessage"><?php echo htmlspecialchars($Message); ?></p>
      </form>
      <section class="card">
        <h2>My Course List</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Title</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Students</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="courseRows">
              <?php foreach ($Courses as $ROW) { ?>
              <tr>
                <td><?php echo htmlspecialchars($ROW["title"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["subject"]); ?></td>
                <td><?php echo htmlspecialchars($ROW["description"] ?? ""); ?></td>
                <td><?php echo (int) $ROW["students"]; ?></td>
                <td><form method="post" action="" onsubmit="return confirm('Delete this course?');"><input type="hidden" name="id" value="<?php echo (int) $ROW['id']; ?>" /><button type="submit" name="delete">Delete</button></form></td>
              </tr>
              <?php } ?>
              <?php if (empty($Courses)) { ?>
              <tr><td colspan="5">You have not created any course yet.</td></tr>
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
