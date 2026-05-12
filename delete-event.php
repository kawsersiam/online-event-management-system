<?php
session_start();
include 'config.php';

if($_SESSION['user'] != "kawsersiyam645@gmail.com"){
    header("Location: index.php");
}

$sql = "SELECT registrations.id,
               registrations.user_email,
               events.title
        FROM registrations
        JOIN events
        ON registrations.event_id = events.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Registrations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 class="admin-title">All Event Registrations</h1>

<table border="1" cellpadding="10" align="center">

<tr>
    <th>User Email</th>
    <th>Event Name</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['user_email']; ?></td>
    <td><?php echo $row['title']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>