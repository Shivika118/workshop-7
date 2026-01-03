<?php
include 'db.php';

if (isset($_POST['register'])) {

    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $password = $_POST['password'];

    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $student_id, $full_name, $password_hash);
        mysqli_stmt_execute($stmt);

        header("Location: login.php");
        exit();
    } else {
        echo "Prepare failed: " . mysqli_error($conn);
    }
}
?>

<h2>Student Registration:</h2>
<style>
 form {
    
    width: fit-content;           
    max-width: 500px;            
    margin: 20px 0;
    color: white;
    background: #3b3b3bff;
    padding: 30px 40px;
    border-radius: 10px;
}
a{
    color: white;
    text-decoration: none;
    font-size: 18px;
}

input[type="text"],
input[type="password"] {
    width: 350px;                 
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #efe6e6ff;
    border-radius: 5px;
}


button {
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background-color: #6b6e6cff;
}
</style>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Full Name: <input type="text" name="full_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button><br><br>
    <a href="login.php">Already have an account?</a>
</form>
 