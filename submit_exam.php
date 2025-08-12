<?php
session_start(); 


if(isset($_SESSION['user_id'])) {
   
    $user_id = $_SESSION['user_id'];
    
    
} else {
    
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ - Thi Trắc Nghiệm Trực Tuyến</title>
    <style>
    body {
        font-family: 'Open Sans', Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f0f0f0;
        line-height: 1.6;

        background: url('https://img.powerpoint.com.vn/uploads/2019/06/09/hinh-nen-powerpoint-don-gian-voi-tong-mau-am_092720616.jpg');
        background-size: cover;
        background-position: center center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }


    header {
        background-color: #FF9900;
        color: #ffffff;
        padding: 10px 0;
    }


    nav ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    nav ul li {
        display: inline-block;
        margin-right: -4px;
    }

    nav a {
        text-decoration: none;
        color: white;
        padding: 10px 15px;
        display: block;
    }

    nav a:hover {
        background-color: #FF6600;
        transition: background-color 0.3s;
    }


    .main-content {
        max-width: 960px;
        margin: 40px auto;
        padding: 20px;

        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #333333;
        margin-top: 0;
    }


    .exam-list {
        list-style-type: none;
        padding: 0;
    }

    .exam-item {
        margin-bottom: 5px;
    }

    .exam-link {
        text-decoration: none;
        color: #0056b3;
        display: block;
        padding: 10px;

        border-left: 4px solid #0056b3;
    }

    .exam-link:hover {
        background-color: #e9e9e9;
        transition: background-color 0.3s;
    }


    .submit-button {
        background-color: #28a745;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
    }

    .submit-button:hover {
        background-color: #218838;
        transition: background-color 0.3s;
    }

    .container {
        margin: 40px auto;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        width: 90%;
        max-width: 980px;
        background: #ffffff;

        background-image: linear-gradient(135deg, #ece9e6 0%, #ffffff 100%);
    }

    .results {
        max-width: 940px;
        margin: 50px auto;
        padding: 2rem 2.5rem;
        border: none;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1), 0 3px 3px rgba(0, 0, 0, 0.12);
        font-size: 1.15rem;
        line-height: 1.7;
        color: #2c3e50;
        background: #ecf0f1;
        border-radius: 10px;
        /* Tạo hiệu ứng "floating" nhẹ nhàng */
        transform: translate3d(0, -1px, 0);
        transition: transform 0.3s ease;
    }

    .results:hover {
        /* "Nổi" lên khi hover */
        transform: translate3d(0, -3px, 0);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2), 0 6px 6px rgba(0, 0, 0, 0.15);
    }

    .results h3 {
        color: #2980b9;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #2980b9;
        font-weight: 700;
        text-transform: uppercase;
    }

    .results p {
        margin-bottom: 1rem;
        padding-left: 2rem;

        background-size: 24px 24px;
    }

    .results p.correct {
        color: #27ae60;
        font-weight: bold;

        background-image: url('check_icon.svg');
    }

    .results p.incorrect {
        color: #c0392b;
        font-weight: bold;

        background-image: url('cross_icon.svg');
    }


    .results p:hover {
        background-color: #f8f9fa;
        border-left: 4px solid #3498db;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
    }


    .export-button {
        background-color: #FF9900;
        color: white;
        padding: 10px 24px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
        margin-top: 20px;
        transition: background-color 0.3s;
    }

    .export-button:hover {
        background-color: #FF6600;
    }


    footer {
        background-color: #FF9900;
        color: #333;
        text-align: center;
        padding: 20px 0;
        position: relative;
        bottom: auto;
        left: auto;
        width: 100%;
        clear: both;
    }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <h1>Thi Trắc Nghiệm Online</h1>
        </div>
        <nav>
            <ul>
                <li><a href="Ftrangchu.php">Trang Chủ</a></li>
                <li><a href="ThemExams.html">Thêm kỳ thi</a></li>
                <li><a href="FThemcauhoi.php">Thêm câu hỏi</a></li>
                <li><a href="login_form.html">Đăng Xuất</a></li>
            </ul>
        </nav>
    </header>



    <div class="results">
        <?php
        include 'connect.php';




        $exam_id = isset($_POST['exam_id']) ? (int)$_POST['exam_id'] : 0;
        $answers = isset($_POST['answers']) ? $_POST['answers'] : [];
        $startTime = new DateTime($_POST['startTime']);
        $finishTime = new DateTime(); 
        $interval = $finishTime->diff($startTime);
        $duration = $interval->format('%H:%I:%S'); 
        $score = 0;
        // Lấy tổng số câu hỏi từ cơ sở dữ liệu
$stmt = $conn->prepare("SELECT COUNT(*) as total_questions FROM Questions WHERE exam_id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$total_questions_result = $stmt->get_result();
$total_questions_row = $total_questions_result->fetch_assoc();
$total_questions = $total_questions_row['total_questions'];

        if ($exam_id && count($answers) > 0) {
            foreach ($answers as $question_id => $answer_id) {
                
                $stmt = $conn->prepare("SELECT * FROM Answers WHERE question_id = ? AND answer_id = ? AND is_correct = 1");
                $stmt->bind_param("ii", $question_id, $answer_id);
                
                $stmt->execute();
                $result = $stmt->get_result();
                
                
                if ($result->num_rows > 0) {
                    $score++;
                }
                
            }
            
            
            $percentage = ($score / $total_questions) * 10;

        
            
            $finish_time = date('Y-m-d H:i:s'); 

            $stmt = $conn->prepare("INSERT INTO Results (user_id, exam_id, score, total_questions, percentage, duration)
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiiis", $user_id, $exam_id, $score, $total_questions, $percentage, $duration);
        $success = $stmt->execute();

        if ($success) {
            
            echo "Bài thi đã được nộp! <br/>";
            echo "Bạn đã trả lời đúng $score câu trên tổng số $total_questions câu hỏi. <br/>";
            echo "Điểm số của bạn là: " . ($score / $total_questions) * 10 . " <br/>";
            echo "Thời gian hoàn thành: $duration <br/>";
        
            foreach($answers as $question_id => $answer_id){
            
            $stmt = $conn->prepare("SELECT question_text FROM Questions WHERE question_id = ?");
            $stmt->bind_param("i", $question_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $question_text = $result->fetch_assoc()['question_text'];
            
            
            $stmt = $conn->prepare("SELECT answer_text, is_correct FROM Answers WHERE answer_id = ?");
            $stmt->bind_param("i", $answer_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $answer = $result->fetch_assoc();
        
            
            echo "<h3>Câu hỏi: $question_text</h3>";
            echo "<p>Câu trả lời của bạn: " . $answer['answer_text'];
        
            
            if($answer['is_correct'] == 1){
                echo " - Đúng</p>";
            } else {
                $stmt = $conn->prepare("SELECT answer_text FROM Answers WHERE question_id = ? AND is_correct = 1");
                $stmt->bind_param("i", $question_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $correct_ans = $result->fetch_assoc()['answer_text'];
        
                echo " - Sai. Đáp án đúng: $correct_ans </p>";
            }
            
            }
            
            echo '<a href="export.php?score='.$score.'&total_questions='.$total_questions.'&duration='.$duration.'" class="export-button">Xuất File Excel</a>';

        } else {
            echo "Không thể lưu kết quả bài thi. Vui lòng thử lại.";
        }
            
        } else {
            
            echo "Không có thông tin bài thi hợp lệ để nộp.";
            exit();
        }

        $conn->close();
        ?>
    </div>

    <footer>
        <p>&copy; 2024 Thi Trắc Nghiệm Online !</p>
    </footer>
</body>

</html>