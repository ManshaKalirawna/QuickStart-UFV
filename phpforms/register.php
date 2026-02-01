<?php

// Database connection
$conn = new mysqli('localhost', 'test', '12345', 'dbtest');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $position = $_POST['position'];
    $wage = $_POST['wage'];
    $department = $_POST['department'];

    // Insert data into the database
    $query = "INSERT INTO 300207203employees (name, email, password, position, wage, department) VALUES ('$name', '$email', '$password', '$position', '$wage', '$department')";
    if ($conn->query($query)) {
        alert ("Registration successful!");
    } else {
        echo "Error: " . $conn->error;
    }

    header("refresh:2; url=../pages/login.html");
}
?>
