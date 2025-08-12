<?php
session_start(); 
include 'connect.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    
    $stmt = $conn->prepare("SELECT full_name FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $full_name = $row['full_name']; 
    } else {
        $full_name = "Khách"; 
    }

    $stmt->close();
    $conn->close();
} else {
   
    $full_name = "Khách";
}

?>

<?php


$score = isset($_GET['score']) ? $_GET['score'] : '';
$total_questions = isset($_GET['total_questions']) ? $_GET['total_questions'] : '';
$duration = isset($_GET['duration']) ? $_GET['duration'] : '';


$data = array(
    array('Ho Va Ten:',  $full_name),
    array('Diem :', $score),
    array('So cau Hoi:', $total_questions),
    array('Thoi Gian:', $duration)
);


header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="exam_results.csv"');


$output = fopen('php://output', 'w');


foreach ($data as $row) {
    fputcsv($output, $row);
}


fclose($output);
?>
