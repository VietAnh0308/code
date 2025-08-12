<?php
session_start();

include 'connect.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    $stmt = $conn->prepare("SELECT user_id, password FROM Users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    
    $result = $stmt->get_result();

    
    $stmt->close();

    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stored_password = $user['password'];
        if ($password === $stored_password) {
            
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $user['user_id'];
            
            header("Location: Ftrangchu.php");
            exit();
        } else {
            
            $_SESSION['error'] = "Mật khẩu bạn nhập không chính xác.";
            header("Location: login_form.html"); 
        }
    } else {
        
        $_SESSION['error'] = "Tên đăng nhập chưa từng tồn tại.";
        header("Location: login_form.html"); // Redirect back to the login page
        exit();
    }

    
    $conn->close();
}
?>