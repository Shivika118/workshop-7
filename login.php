<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {

    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    
    $sql = "SELECT * FROM students WHERE student_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $student_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $student = mysqli_fetch_assoc($result);

        
        if ($student && password_verify($password, $student['password_hash'])) {

            $_SESSION['logged_in'] = true;
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['full_name'] = $student['full_name'];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Invalid Student ID or Password";
        }

    } else {
        echo "Prepare failed: " . mysqli_error($conn);
    }
}
?>

<h2>Student Login:</h2>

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
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button><br><br>
    <a href="register.php">Create new account</a>
</form>


