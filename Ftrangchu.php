<?php
session_start();
include 'connect.php';


if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    
    $stmt = $conn->prepare("SELECT full_name FROM Users WHERE id = ?");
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


.search-form {
    margin-top: 20px; 
    text-align: center; 
}


.search-form input[type="text"] {
    padding: 10px;
    font-size: 1rem;
    border: 1px solid #ddd;
    border-radius: 4px; 
    width: calc(50% - 100px); 
    margin-right: -4px; 
}

.search-form button {
    padding: 10px 20px;
    background-color: #FF9900; 
    color: white;
    border: none;
    border-radius: 4px; 
    cursor: pointer; 
    font-size: 1rem;
}


.search-form button:hover {
    background-color: #FF6600; 
}

footer {
    background-color: #FF9900;
    color: #333;
    text-align: center;
    padding: 20px 0;
    position:fixed; 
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

    <div class="main-content">
        <h2>Xin chào, <?php echo htmlspecialchars($full_name); ?>!</h2>
        
        
        <form method="GET" action="" class="search-form">
            <input type="text" name="search" placeholder="Tìm kiếm kỳ thi...">
            <button type="submit">Tìm kiếm</button>
        </form>
        
        
        <div class="container">
            <h2>Danh sách kỳ thi</h2>
            <ul class="exam-list">
                <?php
                include 'connect.php';

                
                $search = isset($_GET['search']) ? $_GET['search'] : '';

                
                $sql = "SELECT exam_id, exam_name FROM Exams WHERE exam_name LIKE ?";
                $stmt = $conn->prepare($sql);
                $searchParam = "%{$search}%";
                $stmt->bind_param("s", $searchParam);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<li class='exam-item'><a class='exam-link' href='start_exam.php?exam_id=" . $row["exam_id"] . "'>" . $row["exam_name"] . "</a></li>";
                    }
                } else {
                    echo "<p>Không tìm thấy kỳ thi.</p>";
                }

                $stmt->close();
                $conn->close();
                ?>
            </ul>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Thi Trắc Nghiệm Online !</p>
    </footer>
</body>
</html>