CREATE TABLE Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Exams (
    exam_id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(255) NOT NULL,
    description TEXT,
    duration_minutes INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT,
    question_text TEXT,
    question_type ENUM('multiple_choice', 'fill_in_the_blank', 'drag_and_drop', 'essay'),
    correct_answer TEXT,
    FOREIGN KEY (exam_id) REFERENCES Exams(exam_id)
);

CREATE TABLE Answers (
    answer_id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT,
    answer_text TEXT,
    is_correct BOOLEAN,
    answered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES Questions(question_id)
);

CREATE TABLE Results (
    Result_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    exam_id INT,
    score INT,
    total_questions INT,
    percentage DECIMAL(5,2),
    duration TIME, 
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (exam_id) REFERENCES Exams(exam_id)
);

CREATE TABLE ExamSuggestions (
    Suggestion_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    exam_id INT,
    suggestion_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (exam_id) REFERENCES Exams(exam_id)
);
INSERT INTO Exams (exam_name, description, duration_minutes) VALUES
('Đề thi Toán', 'Kiểm tra kỹ năng toán học', 60),
('Đề thi Khoa học', 'Kiểm tra kiến thức về các môn khoa học', 75);
-- Đề thi Toán
INSERT INTO Questions (exam_id, question_text, question_type, correct_answer) VALUES
(1, '2 + 2 bằng mấy?', 'multiple_choice', '4'),
(1, 'Căn bậc hai của 25 là bao nhiêu?', 'multiple_choice', '5'),
(1, '2 x 6 bằng mấy?', 'multiple_choice', '12'),
(1, '3 x 8 bằng mấy?', 'multiple_choice', '24'),
(1, '10 + 5 bằng mấy?', 'multiple_choice', '15'),
(1, '20 - 7 bằng mấy?', 'multiple_choice', '13'),
(1, '7 x 3 bằng mấy?', 'multiple_choice', '21'),
(1, '40 ÷ 5 bằng mấy?', 'multiple_choice', '8'),
(1, '10 - 4 bằng mấy?', 'multiple_choice', '6'),
(1, '4² bằng mấy?', 'multiple_choice', '16');

-- Đề thi Khoa học
INSERT INTO Questions (exam_id, question_text, question_type, correct_answer) VALUES
(2, 'Nguyên tử của nguyên tố nào có số nguyên tử lớn nhất?', 'multiple_choice', 'Uranium'),
(2, 'Làm thế nào để đo cường độ âm thanh?', 'multiple_choice', 'Bằng mic'),
(2, 'Làm thế nào để đo cường độ ánh sáng?', 'multiple_choice', 'Bằng lux'),
(2, 'Mặt Trời đứng ở vị trí nào trong hệ mặt trời?', 'multiple_choice', 'Trung tâm'),
(2, 'Làm thế nào để làm nước cất?', 'multiple_choice', 'Qua quá trình sôi'),
(2, 'Thủy ngân là nguyên tố hóa học có ký hiệu gì?', 'multiple_choice', 'Hg'),
(2, 'Trong không khí, phần trăm nhiều nhất là gì?', 'multiple_choice', 'Nitơ'),
(2, 'Quang phổ làm thể hiện của điều gì?', 'multiple_choice', 'Ánh sáng'),
(2, 'Làm thế nào để đo khối lượng?', 'multiple_choice', 'Bằng cân'),
(2, 'Tia nhiệt của Mặt Trời được gọi là gì?', 'multiple_choice', 'Tia hồng ngoại');
-- Đáp án cho câu hỏi trong đề thi Toán
INSERT INTO Answers (question_id, answer_text, is_correct) VALUES
(1, '7', FALSE),
(1, '4', TRUE),
(1, '5', FALSE),
(1, '6', FALSE),

(2, '3', FALSE)
(2, '4', FALSE),
(2, '5', TRUE),
(2, '6', FALSE),

(3, '10', FALSE),
(3, '12', TRUE),
(3, '14', FALSE),
(3, '16', FALSE),

(4, '18', FALSE),
(4, '20', FALSE),
(4, '24', TRUE),
(4, '26', FALSE),

(5, '10', FALSE),
(5, '12', FALSE),
(5, '15', TRUE),
(5, '18', FALSE),

(6, '10', FALSE),
(6, '18', FALSE),
(6, '15', FALSE),
(6, '13', TRUE),

(7, '18', FALSE),
(7, '21', TRUE),
(7, '24', FALSE),
(7, '27', FALSE),

(8, '6', FALSE),
(8, '9', FALSE),
(8, '10', FALSE),
(8, '8', TRUE),

(9, '4', FALSE),
(9, '6', TRUE),
(9, '8', FALSE),
(9, '10', FALSE),

(10, '12', FALSE),
(10, '14', FALSE),
(10, '17', FALSE),
(10, '16', TRUE);

-- Đáp án cho các câu hỏi từ 11 đến 20 trong đề thi Khoa học
INSERT INTO Answers (question_id, answer_text, is_correct) VALUES
(11, 'Uranium', 1), -- Nguyên tử của nguyên tố nào có số nguyên tử lớn nhất?
(11, 'Oxy', 0),
(11, 'Hidro', 0),
(11, 'Nitơ', 0),

(12, 'Bằng mic', 1), -- Làm thế nào để đo cường độ âm thanh?
(12, 'Bằng tai', 0),
(12, 'Bằng mắt', 0),
(12, 'Bằng tay', 0),

(13, 'Bằng lux', 1), -- Làm thế nào để đo cường độ ánh sáng?
(13, 'Bằng milimet', 0),
(13, 'Bằng candela', 0),
(13, 'Bằng volt', 0),

(14, 'Trung tâm', 1), -- Mặt Trời đứng ở vị trí nào trong hệ Mặt Trời?
(14, 'Trái đất', 0),
(14, 'Mặt Trăng', 0),
(14, 'Mặt trời', 0),

(15, 'Qua quá trình sôi', 1), -- Làm thế nào để làm nước cất?
(15, 'Qua quá trình ngưng tụ', 0),
(15, 'Qua quá trình đun sôi', 0),
(15, 'Qua quá trình làm đông lạnh', 0),

(16, 'Hg', 1), -- Thủy ngân là nguyên tố hóa học có ký hiệu gì?
(16, 'H2', 0),
(16, 'HO', 0),
(16, 'O2', 0),

(17, 'Nitơ', 1), -- Trong không khí, phần trăm nhiều nhất là gì?
(17, 'Oxy', 0),
(17, 'Hidro', 0),
(17, 'Cacbon', 0),

(18, 'Ánh sáng', 1), -- Quang phổ làm thể hiện của điều gì?
(18, 'Nhiệt độ', 0),
(18, 'Áp suất', 0),
(18, 'Âm thanh', 0),

(19, 'Bằng cân', 1), -- Làm thế nào để đo khối lượng?
(19, 'Bằng thước đo', 0),
(19, 'Bằng máy đo', 0),
(19, 'Bằng tay', 0),

(20, 'Tia hồng ngoại', 1), -- Tia nhiệt của Mặt Trời được gọi là gì?
(20, 'Tia cực tím', 0),
(20, 'Tia gama', 0),
(20, 'Tia X', 0);
