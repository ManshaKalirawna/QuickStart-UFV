<?php
// Start the session to store user data
session_start();

// Database connection
$conn = new mysqli('localhost', 'test', '12345', 'dbtest');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists in the database
    $query = "SELECT * FROM 300207203employees WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Store user data in session variables
        $_SESSION['name'] = $user['NAME'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['position'] = $user['POSITION'];
        $_SESSION['wage'] = $user['wage'];
        $_SESSION['department'] = $user['department'];

        // Redirect to employee profile
        header('Location: ../phpforms/employeeprofile.php');
        exit();
    } else {
        echo "Invalid email or password.";
    }
}
?>
