<?php

$connection = new mysqli("localhost", "test", "12345", "dbtest");

if ($connection->connect_error) {
    die('Connection Failed: ' . $connection->connect_error);
}

if(!mysqli_select_db($connection,'dbtest'))
{   echo 'Database not selected'; }

$name = $_POST['name'];
$email = $_POST['email'];
$position = $_POST['position'];
$department = $_POST['department'];
$sql = "INSERT INTO employees_300207203 (name, email, position, department) VALUES ('$name','$email', '$position', '$department')";

if (!mysqli_query($connection, $sql)) {
    echo 'Not inserted: ' . mysqli_error($connection);
} else {
    echo "<script>alert('Employee Registered Successfully!');</script>";
}

mysqli_close($connection);

header("refresh:1, url=../pages/Orientation.html");

?>