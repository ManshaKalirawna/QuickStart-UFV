<?php

$connection = new mysqli("localhost", "test", "12345", "dbtest");

if ($connection->connect_error) {
    die('Connection Failed: ' . $connection->connect_error);
}

if(!mysqli_select_db($connection,'dbtest'))
{   echo 'Database not selected'; }

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$sql = "INSERT INTO contactform_300207203 (name, email, message) VALUES ('$name','$email', '$message')";

if (!mysqli_query($connection, $sql)) {
    echo 'Not inserted: ' . mysqli_error($connection);
} else {
    echo 'Inserted';
}

mysqli_close($connection);

header("refresh:2; url=../pages/Contact.html");

?>