<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Martin's Dashboard</title>
    <link rel="stylesheet" href="style.css">
    </head>
    <body>

    <div class="sidebar">Dashboard</div>
    <div class="main">
      <h2>Martin's Dashboard</h2>

        <form method="POST" action="add_student.php">
            <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                    <input type="text" name="subject" placeholder="Subject" required>
                        <input type="number" name="score" placeholder="Score %" required>
                            <button type="submit">Add</button>
                              </form>

                                <table>
                                    <tr><th>Name</th><th>Email</th><th>Subject</th><th>Score</th><th>Actions</th></tr>
                                        <?php
                                            $result = $conn->query("SELECT * FROM students");
                                                while($row = $result->fetch_assoc()):
                                                    ?>
                                                          <tr>
                                                                  <td><?= $row['name'] ?></td>
                                                                          <td><?= $row['email'] ?></td>
                                                                                  <td><?= $row['subject'] ?></td>
                                                                                          <td><?= $row['score'] ?>%</td>
                                                                                                  <td>
                                                                                                            <a href="edit_student.php?id=<?= $row['id'] ?>">Edit</a>
                                                                                                                      <a href="delete_student.php?id=<?= $row['id'] ?>">Delete</a>
                                                                                                                              </td>
                                                                                                                                    </tr>
                                                                                                                                        <?php endwhile; ?>
                                                                                                                                          </table>

                                                                                                                                            <div class="cards">
                                                                                                                                                <?php
                                                                                                                                                      // ✅ Subquery for Top Student
                                                                                                                                                            $top = $conn->query("SELECT name, score FROM students WHERE score = (SELECT MAX(score) FROM students) LIMIT 1")->fetch_assoc();

                                                                                                                                                                  // ✅ Subquery for Best Subject
                                                                                                                                                                        $best = $conn->query("SELECT subject, AVG(score) AS avg_score FROM students GROUP BY subject ORDER BY avg_score DESC LIMIT 1")->fetch_assoc();

                                                                                                                                                                              // ✅ Subquery for Lowest Subject
                                                                                                                                                                                    $low = $conn->query("SELECT subject, AVG(score) AS avg_score FROM students GROUP BY subject ORDER BY avg_score ASC LIMIT 1")->fetch_assoc();

                                                                                                                                                                                          // ✅ Overall Average (subquery)
                                                                                                                                                                                                $overall = $conn->query("SELECT AVG(score) AS avg_score FROM students")->fetch_assoc();
                                                                                                                                                                                                    ?>
                                                                                                                                                                                                        <div class="card">Top Student<br><?= $top['name'] ?> (<?= $top['score'] ?>%)</div>
                                                                                                                                                                                                            <div class="card">Best Subject<br><?= $best['subject'] ?> (<?= round($best['avg_score'],1) ?>%)</div>
                                                                                                                                                                                                                <div class="card">Lowest Subject<br><?= $low['subject'] ?> (<?= round($low['avg_score'],1) ?>%)</div>
                                                                                                                                                                                                                    <div class="card">Overall Average<br><?= round($overall['avg_score'],1) ?>%</div>
                                                                                                                                                                                                                      </div>
                                                                                                                                                                                                                      </div>

                                                                                                                                                                                                                      </body>
                                                                                                                                                                                                                      </html>
                                                                                                                                                                                                                      