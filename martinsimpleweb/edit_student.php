<?php
include 'db.php';

if (isset($_POST['update'])) {
  $id = $_POST['id'];
    $name = $_POST['name'];
      $email = $_POST['email'];
        $subject = $_POST['subject'];
          $score = $_POST['score'];

            $conn->query("UPDATE students SET name='$name', email='$email', subject='$subject', score='$score' WHERE id=$id");
              header("Location: index.php");
              }

              $id = $_GET['id'];
              $student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
              ?>

              <form method="POST">
                <input type="hidden" name="id" value="<?= $student['id'] ?>">
                  <input type="text" name="name" value="<?= $student['name'] ?>" required>
                    <input type="email" name="email" value="<?= $student['email'] ?>" required>
                      <input type="text" name="subject" value="<?= $student['subject'] ?>" required>
                        <input type="number" name="score" value="<?= $student['score'] ?>" required>
                          <button type="submit" name="update">Update</button>
                          </form>
                          