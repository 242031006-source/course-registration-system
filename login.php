<?php
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    // session e user info save
    $_SESSION['user_id'] = $row['student_id'];
    $_SESSION['name'] = $row['name'];

    header("Location: dashboard.php");
    exit();

} else {
    echo "Login Failed";
}

}
?>