<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$score = $_POST['score'];

$conn->query("INSERT INTO students (name, email, subject, score) VALUES ('$name', '$email', '$subject', '$score')");
header("Location: index.php");
?>