<?php

include 'connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $exam_name = $_POST['exam_name'];
    $description = $_POST['description'];
    $duration_minutes = $_POST['duration_minutes'];

  
    $stmt = $conn->prepare("INSERT INTO Exams (exam_name, description, duration_minutes) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $exam_name, $description, $duration_minutes);

  
    if ($stmt->execute()) {
        echo "Thêm kỳ thi mới thành công!";
        header("Location: Ftrangchu.php");
        exit();
    } else {
        echo "Lỗi: " . $stmt->error;
        header("Location: ThemExems.html");
    }
  
    $stmt->close();
    $conn->close();
}
?>