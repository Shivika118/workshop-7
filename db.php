<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "herald_db";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}else{ 
    // echo "Database connected successfully"; 
}
?>
