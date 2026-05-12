<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM events WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: manage-events.php");
?>