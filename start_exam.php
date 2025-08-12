<?php
session_start(); 


if(isset($_SESSION['user_id'])) {
    
    $user_id = $_SESSION['user_id'];
    
} else {
    
    header("Location: login.php");
    exit();
}
?>

<?php

include 'connect.php';


$exam_id = isset($_GET['exam_id']) ? (int) $_GET['exam_id'] : 0;


$stmt_exam = $conn->prepare("SELECT exam_name, description, duration_minutes FROM Exams WHERE exam_id = ?");
$stmt_exam->bind_param("i", $exam_id);
$stmt_exam->execute();
$result_exam = $stmt_exam->get_result();
$exam_info = ($result_exam->num_rows > 0) ? $result_exam->fetch_assoc() : null;


$stmt_questions = $conn->prepare("SELECT q.question_id, q.question_text, a.answer_id, a.answer_text
                        FROM Questions q
                        LEFT JOIN Answers a ON q.question_id = a.question_id
                        WHERE q.exam_id = ?
                        ORDER BY q.question_id, a.answer_id"
                        );
$stmt_questions->bind_param("i", $exam_id);
$stmt_questions->execute();
$result_questions = $stmt_questions->get_result();

$questions = [];

if ($result_questions->num_rows > 0) {
    while ($row = $result_questions->fetch_assoc()) {
        $questions[$row['question_id']]['question_text'] = $row['question_text'];
        $questions[$row['question_id']]['answers'][$row['answer_id']] = $row['answer_text'];
    }
}


$stmt_questions->close();
$stmt_exam->close();
$conn->close();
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

.logo h1 {
    margin: 0;
    font-size: 2em; 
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

    margin: 20px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    width: 90%;
    max-width: 1000px;
}

h2 {
    border-bottom: 2px solid #f4f4f4;
    padding-bottom: 10px;
    margin-bottom: 20px;
}


.question {
    border: 1px solid #ddd;
    margin-bottom: 10px;
    padding: 10px 20px;
    border-radius: 8px;
    background: #fdfdfd;
}

.question h3 {
    margin: 0 0 15px 0;
    color: #555;
}


.answer label {
    display: block;
    background: #fbfbfb;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 10px;
    margin-bottom: 7px;
    cursor: pointer;
}

.answer:hover label {
    background: #f7f7f7;
}


input[type="radio"]:checked + label {
    background-color: #e8f5e9;
    border-color: #4caf50;
}


input[type="submit"] {
    display: block;
    width: 50%;
    padding: 10px;
    margin-top: 20px;
    background-color: #FFCC00;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #FF9900;
}


@media (max-width: 768px) {
    body {
        background-color: #fff;
    }

    .container {
        width: calc(100% - 20px);
        margin: 10px auto;
    }
}


footer {
    background-color: #FF9900;
    color: #333;
    text-align: center;
    padding: 20px 0;
    position:relative; 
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



    <div class="container" >
        
    <?php if ($exam_info): ?>
        
        <h2><?php echo htmlspecialchars($exam_info['exam_name']); ?></h2>
        <p><?php echo htmlspecialchars($exam_info['description']); ?></p>
        <div id="countdown"></div>
        <form action="submit_exam.php" method="post">
            <?php 
            
function shuffle_assoc(&$array) {
    $keys = array_keys($array);
    shuffle($keys);
    foreach($keys as $key) {
        $new[$key] = $array[$key];
    }
    $array = $new;
}

// Xáo trộn câu hỏi
shuffle_assoc($questions);

// Xáo trộn đáp án cho mỗi câu hỏi
foreach ($questions as &$question) {
    shuffle_assoc($question['answers']);
}
            foreach ($questions as $question_id => $data): ?>
                
                <div class='question'>
                    <p><strong><?php echo htmlspecialchars($data['question_text']); ?></strong></p>
                    <?php foreach ($data['answers'] as $answer_id => $answer_text): ?>
                        <label class='answer'>
                            <input type='radio' name='answers[<?php echo $question_id; ?>]' value='<?php echo $answer_id; ?>'>
                            <?php echo htmlspecialchars($answer_text); ?>
                        </label><br>
                        
                    <?php endforeach; ?>
                    
                </div>
            <?php endforeach; ?>
            
            <input type="submit" value="Nộp bài thi">
            <input type="hidden" id="timerInput" name="timer">
            <input type="hidden" name="startTime" value="<?php echo date('Y-m-d H:i:s'); ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>"> 
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
        </form>
    <?php else: ?>
        <p>Không có thông tin về kỳ thi này. Vui lòng kiểm tra lại.</p>
    <?php endif; ?>
    <script>
    window.onload = function() {

        var durationMinutes = <?php echo json_encode($exam_info['duration_minutes']); ?>;
        var durationInSeconds = durationMinutes * 60;
        var display = document.querySelector('#countdown');
      
        if (durationMinutes) {
            startTimer(durationInSeconds, display);
        }
    };

    function startTimer(duration, display) {
    var timer = duration, minutes, seconds;
    
    setInterval(function () {
        minutes = parseInt(timer / 60, 10);
        seconds = parseInt(timer % 60, 10);

        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        display.textContent = minutes + ":" + seconds;
        
       
        document.getElementById('timerInput').value = minutes + ":" + seconds;

        if (--timer < 0) {
            timer = duration;
        }
    }, 1000);
}

</script>

    </div>
</div>



    <footer>
        <p>&copy; 2024 Thi Trắc Nghiệm Online !</p>
    </footer>
</body>
</html>