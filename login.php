<?php

session_start();


include 'db.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    
    $stmt = $conn->prepare(
        "SELECT password FROM students WHERE student_id = ?"
    );

    $stmt->bind_param("s", $student_id);

    
    $stmt->execute();

    $stmt->bind_result($storedhash);

    if ($stmt->fetch() && password_verify($password, $storedhash)) {

        
        $_SESSION['logged_in'] = true;

        header("Location: dashboard.php");
    } else {
        echo "Invalid Student ID or Password";
    }
}
?>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
