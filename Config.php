<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 class="indexhead">Add New Event</h1><br>

 
<form method="POST">
    <input type="text" name="title" placeholder="Event Title" required><br><br>
    <input type="text" name="venue" placeholder="Venue" required><br><br>
    <input type="date" name="date" required><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <button type="submit" name="add">Add Event</button>
</form>
 

</body>
</html>

<?php
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $venue = $_POST['venue'];
    $date = $_POST['date'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO events (title, venue, date, description) 
            VALUES ('$title', '$venue', '$date', '$desc')";
    mysqli_query($conn, $sql);

    echo "<h3 style='color:green;'>Event Added Successfully</h3>";
}
?>