<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 1 - Phân loại điểm</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(240, 147, 251, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            z-index: -1;
        }
        
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1 {
            color: #2d3748;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-align: center;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }
        
        .result {
            padding: 25px;
            margin: 25px 0;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-left: 5px solid #4caf50;
            border-radius: 10px;
            font-size: 1.2em;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .error {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border-left-color: #f44336;
            color: #c62828;
        }
        
        form {
            margin: 30px 0;
            padding: 30px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        label {
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1em;
            display: block;
            margin-bottom: 10px;
        }
        
        input[type="number"] {
            padding: 12px 15px;
            width: 100%;
            max-width: 300px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: white;
        }
        
        input[type="number"]:focus {
            outline: none;
            border-color: #f5576c;
            box-shadow: 0 0 0 3px rgba(245, 87, 108, 0.1);
            transform: translateY(-2px);
        }
        
        button {
            padding: 14px 35px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
            margin-top: 15px;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        }
        
        button:active {
            transform: translateY(-1px);
        }
        
        .nav-links {
            margin-top: 40px;
            padding-top: 25px;
            border-top: 2px solid #e2e8f0;
        }
        
        .nav-links h3 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        
        .nav-links a {
            color: #f5576c;
            text-decoration: none;
            margin: 0 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 5px;
        }
        
        .nav-links a:hover {
            color: #f093fb;
            background: rgba(245, 87, 108, 0.1);
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 1 - Phân loại điểm</h1>
        
        <form method="GET" action="">
            <label for="score">Nhập điểm (0-10):</label><br><br>
            <input type="number" name="score" id="score" step="0.1" min="0" max="10" 
                   value="<?php echo isset($_GET['score']) && $_GET['score'] !== '' ? htmlspecialchars($_GET['score']) : '0'; ?>" 
                   placeholder="Nhập số" required>
            <button type="submit">Kiểm tra</button>
        </form>
        
        <?php
        // bai1_grade.php - Phân loại điểm
        
        // Nhận điểm từ GET hoặc POST
        $score = null;
        if (isset($_GET["score"])) {
            $score = (float)$_GET["score"];
        } elseif (isset($_POST["score"])) {
            $score = (float)$_POST["score"];
        }
        
        if ($score !== null) {
            // Kiểm tra hợp lệ: 0 ≤ score ≤ 10
            if ($score < 0 || $score > 10) {
                echo "<div class='result error'>";
                echo "<strong>Lỗi:</strong> Điểm phải nằm trong khoảng từ 0 đến 10. Bạn đã nhập: " . htmlspecialchars($score);
                echo "</div>";
            } else {
                // Phân loại điểm
                $classification = "";
                if ($score >= 8.5) {
                    $classification = "Giỏi";
                } elseif ($score >= 7.0) {
                    $classification = "Khá";
                } elseif ($score >= 5.0) {
                    $classification = "Trung bình";
                } else {
                    $classification = "Yếu";
                }
                
                // Hiển thị kết quả
                echo "<div class='result'>";
                echo "<strong>Điểm: " . htmlspecialchars($score) . " – Xếp loại: " . htmlspecialchars($classification) . "</strong>";
                echo "</div>";
            }
        } else {
            echo "<div class='result'>";
            echo "Vui lòng nhập điểm vào form phía trên hoặc truyền tham số ?score=... trong URL";
            echo "</div>";
        }
        ?>
        
        <p><a href="?score=8.2">Test với điểm 8.2</a> | <a href="?score=12">Test với điểm 12 (lỗi)</a></p>
        
        <!-- Liên kết đến các bài khác -->
        <div class="nav-links">
            <h3>Các bài tập khác:</h3>
            <p>
                <a href="index.php">Trang chủ</a> |
                <a href="bai2_calc.php">Bài 2 - Máy tính</a> |
                <a href="bai3_loops.php">Bài 3 - Vòng lặp</a>
            </p>
        </div>
    </div>
    
    <script>
        // Tự động chọn text khi click vào input nếu giá trị là 0
        document.getElementById('score').addEventListener('focus', function() {
            if (this.value === '0') {
                this.select();
            }
        });
    </script>
</body>
</html>

