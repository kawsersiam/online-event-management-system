<?php
session_start();
include 'config.php';

if($_SESSION['user'] != "kawsersiyam645@gmail.com"){
    header("Location: index.php");
}

$sql = "SELECT events.title,
COUNT(registrations.id) AS total_registration

FROM events

LEFT JOIN registrations
ON events.id = registrations.event_id

GROUP BY events.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 class="admin-title">Event Registration Report</h1>

<table border="1" cellpadding="10" align="center">

<tr>
    <th>Event Name</th>
    <th>Total Registration</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['total_registration']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>