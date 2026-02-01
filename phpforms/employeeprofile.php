<?php
// Start the session to access user data
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: ../pages/login.html'); // Redirect to login page if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpg" href="../images/ufvlogo.jpg">
    <link rel="stylesheet" type="text/css" href="../styles/employeeprofile.css">
    <title>Employee Profile</title>
</head>
<body>
    <header class="header">
        <div class="welcomeheader">
            <a href="../Home.html"><img id="headerimg" src="../images/ufvlogo-transparent.png" alt="UFV Logo" /></a>
            <h1 id="headertitle">Welcome to </br>UFV</h1>
        </div>
        <div class="orientationheader">
            <h1>EMPLOYEE PROFILE</h1>
        </div>
    </header>

    <main class="main">
        <section>
            <h1>Welcome to Your Profile, <?php echo $_SESSION['name']; ?></h1>
            <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
            <p><strong>Position:</strong> <?php echo $_SESSION['position']; ?></p>
            <p><strong>Wage:</strong> $<?php echo $_SESSION['wage']; ?></p>
            <p><strong>Department:</strong> <?php echo $_SESSION['department']; ?></p>
            <form action="logout.php" method="POST">
                <button type="submit">Logout</button>
            </form>
        </section>
        <button id="backtotop">⬆</button>
    </main>
    <script src="../javascript/home.js"></script>
</body>
</html>
