<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$course_id = $_POST['course_id'];

$sql = "INSERT INTO registrations (student_id, course_id) 
        VALUES ('$user_id', '$course_id')";

mysqli_query($conn, $sql);

header("Location: mycourses.php");
?>