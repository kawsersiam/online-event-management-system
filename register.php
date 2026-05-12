<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1 class="indexhead">REGISTER YOUR EVENT</h1>
<div class="event-container">
    <form class="event" method="POST">
        <input type="text" name="name" placeholder="Enter Your Name" required><br><br>
        <input type="email" name="email" placeholder="Enter Your Email" required><br><br>
        <input type="number" name="mobile" placeholder="Enter Your Mobile Number" required><br><br>
        <input type="password" name="password" placeholder="Enter Password" required><br><br>
        <button type="submit" name="submit">SUBMIT</button>
    </form>
 </div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    mysqli_query($conn, $sql);

    echo "<h3 style='color: green; text-align:center;'>Registration Successful!</h3>";}
?>