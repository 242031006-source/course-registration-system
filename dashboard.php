<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}
?><!DOCTYPE html><html>
<head>
    <title>Dashboard</title><style>
    body {
        font-family: Arial;
        text-align: center;
        background: #f4f4f4;
    }

    .box {
        margin-top: 100px;
    }

    a {
        display: block;
        margin: 10px;
        padding: 10px;
        background: blue;
        color: white;
        text-decoration: none;
        width: 200px;
        margin-left: auto;
        margin-right: auto;
    }

    a:hover {
        background: darkblue;
    }
</style>

</head><body><div class="box">
    <h2>Welcome <?php echo $_SESSION['name']; ?> 🎉</h2><a href="courses.php">📚 View Courses</a>
<a href="mycourses.php">✅ My Courses</a>
<a href="logout.php">🚪 Logout</a>

</div></body>
</html>