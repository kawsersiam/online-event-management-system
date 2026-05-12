<head>
    <link rel="stylesheet" href="style.css">
</head>
<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<h1 class="indexhead">Manage Events</h1>

<a href="add-event.php"><button>Add New Event</button></a>
<a href="admin-registrations.php">
    <button>All Registrations</button>
</a>

<a href="event-report.php">
    <button>Event Report</button>
</a>

<div class="event-container">

<?php
$sql = "SELECT * FROM events";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>
    <div class="event">
        <h3 class="eventHead"><?php echo $row['title']; ?></h3>
        <p class="eventHead"><?php echo $row['date']; ?></p>
        <p class="eventHead"><?php echo $row['venue']; ?></p>

        <a href="edit-event.php?id=<?php echo $row['id']; ?>">
            <button>Edit</button>
        </a>

        <a href="delete-event.php?id=<?php echo $row['id']; ?>">
            <button>Delete</button>
        </a>
    </div>
<?php
}

?>
</div>
