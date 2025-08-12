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
.main-content::-webkit-scrollbar {
    width: 10px;    
    height: 10px;   
}


.main-content::-webkit-scrollbar-thumb {
    background: #888;   
    border-radius: 5px;  
}


.main-content::-webkit-scrollbar-thumb:hover {
    background: #555; 
}


.main-content::-webkit-scrollbar-track {
    background: #f1f1f1; 
    border-radius: 5px;  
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


.submit-button:hover {
    background-color: #218838; 
    transition: background-color 0.3s;
}




:root {
    --primary-color: #FF9900;
    --hover-color: #FF6600;
    --text-color: #333;
    --label-color: #555;
    --border-radius: 0.25em;
    --border-color: #ddd;
    --container-padding: 1em;
}

.form-container {
    display: flex;
    flex-wrap: wrap;
    gap: 2%; 
    margin-bottom: 20px;
}

.cauhoi,
.dapan {
    flex: 0 0 48%; 
}

@media (max-width: 768px) {
    .cauhoi,
    .dapan {
        flex: 0 0 100%; 
    }
}

.form-container fieldset {
    border: 1px solid var(--border-color);
    padding: var(--container-padding);
    margin-bottom: 15px;
    border-radius: var(--border-radius);
}

.form-container fieldset legend {
    font-weight: 600;
    color: var(--text-color);
}

.form-container label {
    display: block;
    margin-bottom: 5px;
    color: var(--label-color);
}

.form-container input[type="text"],
.form-container select,
.form-container textarea {
    width: calc(100% - 2em); 
    padding: var(--container-padding);
    border-radius: var(--border-radius);
    border: 1px solid #ccc;
    margin-bottom: 10px;
}

.form-container textarea {
    height: 120px;
    resize: vertical;
}

.form-container input[type="submit"] {
    background-color: var(--primary-color);
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: var(--border-radius);
    cursor: pointer;
    font-size: 1em;
    transition: background-color 0.3s ease; 
}

.form-container input[type="submit"]:hover {
    background-color: var(--hover-color);
}



footer {
    background-color: #FF9900;
    color: #333;
    text-align: center;
    padding: 20px 0;
    position:relative; 
    bottom: 0; 
    left: 0; 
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

    <form action="Themcauhoi.php" method="post">
    <div class="form-container">
        <div class = "cauhoi">
        <fieldset>
            <legend>Câu Hỏi:</legend>
            <?php
    
            include 'connect.php';

            $sql = "SELECT exam_id, exam_name FROM Exams ORDER BY exam_name";
            $result = $conn->query($sql);
            ?>

            <p>
                <label for="exam_id">Kỳ Thi:</label>
                <select name="exam_id" id="exam_id" required>
                <?php

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<option value=\"" . $row["exam_id"] . "\">" . $row["exam_name"] . "</option>";
                    }
                } else {
                    echo "<option value=\"\">Không có kỳ thi nào</option>";
                }
                ?>
                </select>
            </p>
            <p>
                <label for="question_text">Nội dung câu hỏi:</label>
                <textarea name="question_text" id="question_text" required></textarea>
            </p>
            <p>
                <label for="question_type">Loại Câu Hỏi:</label>
                <select name="question_type" id="question_type" required>
                    <option value="multiple_choice">Trắc nghiệm</option>
                    <!-- <option value="fill_in_the_blank">Điền vào chỗ trống</option>
                    <option value="true_false">Đúng/Sai</option>
                    <option value="essay">Tự luận</option> -->
                </select>
            </p>
            <input type="submit" value="Thêm Câu Hỏi và Đáp Án">
        </fieldset>
        </div>
        
        <div class = "dapan">
        <fieldset>
            <legend>Đáp Án:</legend>
            <p>
                <label for="answer_a">Đáp Án A:</label>
                <input type="text" name="answers[]" id="answer_a" required>
            </p>
            <p>
                <label for="answer_b">Đáp Án B:</label>
                <input type="text" name="answers[]" id="answer_b" required>
            </p>
            <p>
                <label for="answer_c">Đáp Án C:</label>
                <input type="text" name="answers[]" id="answer_c" required>
            </p>
            <p>
                <label for="answer_d">Đáp Án D:</label>
                <input type="text" name="answers[]" id="answer_d" required>
            </p>
            <p>
                <label for="correct_answer">Đáp Án Đúng:</label>
                <select name="correct_answer" id="correct_answer" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </p>
        </fieldset>
        </div>
    </div>
        
       
    </form>
    <footer>
        <p>&copy; 2024 Thi Trắc Nghiệm Online !</p>
    </footer>
</body>
</html>