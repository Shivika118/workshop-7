<?php 
session_start();

if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit();
}
$theme = "light";
if(isset($_COOKIE['theme'])){
    $theme = $_COOKIE['theme'];
}
if(isset($_POST['save'])){
    $theme = $_POST['theme'];
    setcookie("theme", $theme, time() + 86400 * 7);
}
if($theme == "dark"){
    $bg = "black";
    $color = "white";
}
else{
    $bg = "white";
    $color = "black";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preference</title>
    <style>
        body{
            background-color: <?php echo $bg; ?>;
            color: <?php echo $color; ?>;
        }
        a{
            text-decoration: none;
            color: grey;
            font-size: 22px;
        }
    </style>
</head>
<body>
    <h2>Change Theme</h2>
    <form method="post">
        <select name="theme">
            <option value="light" <?php if($theme == "light") echo "selected";?>>Light Mode</option>
            <option value="dark" <?php if($theme == "dark") echo "selected"; ?> >Dark Mode</option>
        </select><br><br>
        <button name="save">Save</button>
    </form><br><br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>