<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 2 - Máy tính mini</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
                radial-gradient(circle at 20% 50%, rgba(79, 172, 254, 0.3) 0%, transparent 50%),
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
            font-size: 1.3em;
            text-align: center;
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
        
        .form-group {
            margin: 20px 0;
        }
        
        label {
            display: inline-block;
            width: 120px;
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1em;
        }
        
        input[type="number"], select {
            padding: 12px 15px;
            width: 250px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: white;
        }
        
        input[type="number"]:focus, select:focus {
            outline: none;
            border-color: #00f2fe;
            box-shadow: 0 0 0 3px rgba(0, 242, 254, 0.1);
            transform: translateY(-2px);
        }
        
        button {
            padding: 14px 35px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
            margin-top: 10px;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(79, 172, 254, 0.6);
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
            color: #00f2fe;
            text-decoration: none;
            margin: 0 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 5px;
        }
        
        .nav-links a:hover {
            color: #4facfe;
            background: rgba(79, 172, 254, 0.1);
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            input[type="number"], select {
                width: 100%;
                margin-top: 5px;
            }
            
            label {
                display: block;
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 2 - Máy tính mini</h1>
        
        <form method="GET" action="">
            <div class="form-group">
                <label for="a">Số a:</label>
                <input type="number" name="a" id="a" step="any" 
                       value="<?php echo isset($_GET['a']) && $_GET['a'] !== '' ? htmlspecialchars($_GET['a']) : '0'; ?>" 
                       placeholder="Nhập số" required>
            </div>
            
            <div class="form-group">
                <label for="op">Phép toán:</label>
                <select name="op" id="op">
                    <option value="add" <?php echo (isset($_GET['op']) && $_GET['op'] == 'add') ? 'selected' : ''; ?>>Cộng (+)</option>
                    <option value="sub" <?php echo (isset($_GET['op']) && $_GET['op'] == 'sub') ? 'selected' : ''; ?>>Trừ (-)</option>
                    <option value="mul" <?php echo (isset($_GET['op']) && $_GET['op'] == 'mul') ? 'selected' : ''; ?>>Nhân (*)</option>
                    <option value="div" <?php echo (isset($_GET['op']) && $_GET['op'] == 'div') ? 'selected' : ''; ?>>Chia (/)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="b">Số b:</label>
                <input type="number" name="b" id="b" step="any" 
                       value="<?php echo isset($_GET['b']) && $_GET['b'] !== '' ? htmlspecialchars($_GET['b']) : '0'; ?>" 
                       placeholder="Nhập số" required>
            </div>
            
            <button type="submit">Tính toán</button>
        </form>
        
        <?php
        // bai2_calc.php - Máy tính mini
        
        $a = (float) ($_GET["a"] ?? 0);
        $b = (float) ($_GET["b"] ?? 0);
        $op = $_GET["op"] ?? "add"; // Các toán tử: add|sub|mul|div (cộng|trừ|nhân|chia)
        
        $result = null;
        $error = null;
        
        // Xử lý bằng switch-case với các phép toán
        if (isset($_GET["a"]) && isset($_GET["b"]) && isset($_GET["op"])) {
            switch ($op) {
                case "add":
                    $result = $a + $b;
                    $opSymbol = "+";
                    break;
                
                case "sub":
                    $result = $a - $b;
                    $opSymbol = "-";
                    break;
                
                case "mul":
                    $result = $a * $b;
                    $opSymbol = "*";
                    break;
                
                case "div":
                    if ($b == 0) {
                        $error = "Không chia được cho 0";
                    } else {
                        $result = $a / $b;
                        $opSymbol = "/";
                    }
                    break;
                
                default:
                    $error = "Phép toán không hợp lệ. Chỉ chấp nhận: add, sub, mul, div";
                    break;
            }
            
            // Hiển thị kết quả
            if ($error !== null) {
                echo "<div class='result error'>";
                echo "<strong>" . htmlspecialchars($error) . "</strong>";
                echo "</div>";
            } else {
                echo "<div class='result'>";
                echo "<strong>" . htmlspecialchars($a) . " " . htmlspecialchars($opSymbol) . " " . htmlspecialchars($b) . " = " . htmlspecialchars($result) . "</strong>";
                echo "</div>";
            }
        }
        ?>
        
        <p>
            <a href="?a=10&b=3&op=mul">Test: 10 × 3</a> | 
            <a href="?a=10&b=0&op=div">Test: 10 ÷ 0 (lỗi)</a>
        </p>
        
        <!-- Liên kết đến các bài khác -->
        <div class="nav-links">
            <h3>Các bài tập khác:</h3>
            <p>
                <a href="index.php">Trang chủ</a> |
                <a href="bai1_grade.php">Bài 1 - Phân loại điểm</a> |
                <a href="bai3_loops.php">Bài 3 - Vòng lặp</a>
            </p>
        </div>
    </div>
    
    <script>
        // Tự động chọn text khi click vào input nếu giá trị là 0
        document.getElementById('a').addEventListener('focus', function() {
            if (this.value === '0') {
                this.select();
            }
        });
        document.getElementById('b').addEventListener('focus', function() {
            if (this.value === '0') {
                this.select();
            }
        });
    </script>
</body>
</html>

