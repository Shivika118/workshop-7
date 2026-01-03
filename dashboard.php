<?php
session_start();


if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}


$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";


$bgColor = ($theme === "dark") ? "#000" : "#fff";
$textColor = ($theme === "dark") ? "#fff" : "#000";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            background-color: <?= $bgColor ?>;
            color: <?= $textColor ?>;
            font-family: Arial, sans-serif;
        }
        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: <?= $textColor ?>;
            font-weight: bold;
        }
        button {
            padding: 6px 12px;
        }
    </style>
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($_SESSION['full_name']); ?></h2>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="preference.php">Change Theme</a>
    <a href="logout.php">Logout</a>
</nav>

<hr>



</body>
</html>
