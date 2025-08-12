<?php

session_start(); 

include 'connect.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $exam_id = $_POST['exam_id'];
    $question_text = $_POST['question_text'];
    $question_type = $_POST['question_type'];
    $answers = $_POST['answers'];
    $correct_answer = $_POST['correct_answer']; 
    $correct_answer_text = $answers[array_search($correct_answer, ['A', 'B', 'C', 'D'])]; 

    
    $stmt = $conn->prepare("INSERT INTO Questions (exam_id, question_text, question_type, correct_answer) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $exam_id, $question_text, $question_type, $correct_answer_text);
    $stmt->execute();
    $question_id = $stmt->insert_id; 
    $stmt->close();

   
    $answers_keys = ['A', 'B', 'C', 'D']; 
    foreach ($answers as $index => $answer_text) {
        
        $is_correct = ($answers_keys[$index] == $correct_answer ) ? 1 : 0;
        
        
        $stmt = $conn->prepare("INSERT INTO Answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $question_id, $answer_text, $is_correct);
        $stmt->execute();
        $stmt->close();
    }

   
    echo "Câu hỏi và đáp án đã được thêm thành công!";
    header("Location: Ftrangchu.php");
        exit();
   
}


$conn->close();
?>