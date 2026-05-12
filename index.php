<head>
    <link rel="stylesheet" href="style.css">
</head>
<?php
session_start();
include 'config.php';

$id = $_GET['id'];

$sql = "SELECT * FROM events WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<h1 class="indexhead">Edit Event</h1><br>

<form method="POST">
    <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>
    <input type="text" name="venue" value="<?php echo $row['venue']; ?>"><br><br>
    <input type="date" name="date" value="<?php echo $row['date']; ?>"><br><br>
    <textarea name="description"><?php echo $row['description']; ?></textarea><br><br>
    <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $venue = $_POST['venue'];
    $date = $_POST['date'];
    $desc = $_POST['description'];

    $sql = "UPDATE events SET 
            title='$title', venue='$venue', date='$date', description='$desc'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: manage-events.php");
}
?>