<?php
include 'connect.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname =  $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO Users (full_name, username, email, password) VALUES ('$fullname', '$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login_form.html");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        header("Location: Dangky.html");
    }
}
?>
