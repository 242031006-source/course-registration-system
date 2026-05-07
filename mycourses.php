<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT courses.course_name 
        FROM registrations 
        JOIN courses 
        ON registrations.course_id = courses.course_id 
        WHERE registrations.student_id='$user_id'";

$result = mysqli_query($conn, $sql);
?><!DOCTYPE html><html>
<head>
    <title>My Courses</title><style>
    body {
        font-family: Arial;
        text-align: center;
        background: #f4f4f4;
    }

    .course {
        background: white;
        padding: 10px;
        margin: 10px auto;
        width: 300px;
        box-shadow: 0px 0px 5px gray;
    }
</style>

</head><body><h2>My Courses</h2><?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<div class='course'>".$row['course_name']."</div>";
    }
} else {
    echo "<p>No courses enrolled</p>";
}
?><br>
<a href="dashboard.php">⬅ Back</a></body>
</html>