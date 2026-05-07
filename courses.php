<?php
session_start();
include "db.php";

// login check
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

// database theke sob course anar jonno
$sql = "SELECT * FROM courses";
$result = mysqli_query($conn, $sql);
?><!DOCTYPE html><html>
<head>
    <title>Courses</title><style>
    body {
        font-family: Arial;
        text-align: center;
        background: #f4f4f4;
    }

    .course {
        background: white;
        padding: 15px;
        margin: 10px auto;
        width: 300px;
        box-shadow: 0px 0px 5px gray;
        border-radius: 8px;
    }

    button {
        background: green;
        color: white;
        padding: 8px;
        border: none;
        cursor: pointer;
    }

    button:hover {
        background: darkgreen;
    }

    a {
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
    }
</style>

</head><body><h2>📚 Available Courses</h2><?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?><div class="course">
    <p><b><?php echo $row['course_name']; ?></b></p>

    <form action="enroll.php" method="POST">
        <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
        <button type="submit">Enroll</button>
    </form>
</div>

<?php
    }
} else {
    echo "<p>No courses available</p>";
}
?><a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>