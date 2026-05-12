<head>
    <link rel="stylesheet" href="style.css">
</head>
<?php
session_start();
include 'config.php';

$user = $_SESSION['user'];

$sql = "SELECT events.title, events.date, events.venue 
        FROM registrations 
        JOIN events ON registrations.event_id = events.id 
        WHERE registrations.user_email='$user'";

$result = mysqli_query($conn, $sql);
?>

<h1 class="indexhead2">My Events</h1>
<div class="event-container">
<div class="event">
<?php
while($row = mysqli_fetch_assoc($result)){
    echo "<div>";
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['date']."</p>";
    echo "<p>".$row['venue']."</p>";
    echo "</div>";
}
?>
</div>
</div>