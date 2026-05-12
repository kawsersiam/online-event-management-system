<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];
$event_id = $_GET['id'];

$sql = "INSERT INTO registrations (user_email, event_id) 
        VALUES ('$user', '$event_id')";
mysqli_query($conn, $sql);

echo "<h3 style='color:green; text-align:center'>Event Registered Successfully!</h3>";
?>
