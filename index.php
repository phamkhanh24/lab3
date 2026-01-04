<?php
// index.php - Trang chính tích hợp menu và form
require_once "functions.php";

$action = $_GET["action"] ?? "home";
$a = isset($_GET["a"]) ? (float)$_GET["a"] : null;
$b = isset($_GET["b"]) ? (float)$_GET["b"] : null;
$n = isset($_GET["n"]) ? (int)$_GET["n"] : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB03 - Mini Utility</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            z-index: -1;
        }
        
        .container {
            max-width: 900px;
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
        
        h2 {
            color: #2d3748;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }
        
        .menu {
            margin: 30px 0;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .menu a {
            display: inline-block;
            margin: 8px;
            padding: 12px 24px;
            text-decoration: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .menu a::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .menu a:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .menu a:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .menu a:active {
            transform: translateY(-1px);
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
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        button {
            padding: 14px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            margin-top: 10px;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        button:active {
            transform: translateY(-1px);
        }
        
        .result {
            margin: 30px 0;
            padding: 25px;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-left: 5px solid #4caf50;
            border-radius: 10px;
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
        
        .result h3 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 1.5em;
        }
        
        .result p {
            color: #2d3748;
            font-size: 1.1em;
            line-height: 1.6;
        }
        
        .error {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border-left-color: #f44336;
            color: #c62828;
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
            color: #667eea;
            text-decoration: none;
            margin: 0 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 5px;
        }
        
        .nav-links a:hover {
            color: #764ba2;
            background: rgba(102, 126, 234, 0.1);
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            h2 {
                font-size: 2em;
            }
            
            .menu a {
                display: block;
                margin: 10px 0;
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
        <h2>LAB03 - Mini Utility</h2>
        
        <!-- Menu điều hướng -->
        <div class="menu">
            <p>
                <a href='?action=max'>Số lớn nhất</a> |
                <a href='?action=min'>Số nhỏ nhất</a> |
                <a href='?action=prime'>Số nguyên tố</a> |
                <a href='?action=fact'>Giai thừa</a> |
                <a href='?action=gcd'>Ước chung lớn nhất</a>
            </p>
        </div>
        
        <!-- Form nhập liệu -->
        <form method="GET" action="">
            <input type="hidden" name="action" value="<?php echo htmlspecialchars($action); ?>">
            
            <div class="form-group">
                <label for="action">Chức năng:</label>
                <select name="action" id="action" onchange="updateForm()">
                    <option value="max" <?php echo $action == 'max' ? 'selected' : ''; ?>>Tìm số lớn nhất (a, b)</option>
                    <option value="min" <?php echo $action == 'min' ? 'selected' : ''; ?>>Tìm số nhỏ nhất (a, b)</option>
                    <option value="prime" <?php echo $action == 'prime' ? 'selected' : ''; ?>>Kiểm tra số nguyên tố (n)</option>
                    <option value="fact" <?php echo $action == 'fact' ? 'selected' : ''; ?>>Tính giai thừa (n)</option>
                    <option value="gcd" <?php echo $action == 'gcd' ? 'selected' : ''; ?>>Ước chung lớn nhất (a, b)</option>
                </select>
            </div>
            
            <div class="form-group" id="group-a">
                <label for="a">a:</label>
                <input type="number" name="a" id="a" step="any" 
                       value="<?php echo (isset($_GET['a']) && $_GET['a'] !== '') ? htmlspecialchars($_GET['a']) : ''; ?>" 
                       placeholder="Nhập số">
            </div>
            
            <div class="form-group" id="group-b">
                <label for="b">b:</label>
                <input type="number" name="b" id="b" step="any" 
                       value="<?php echo (isset($_GET['b']) && $_GET['b'] !== '') ? htmlspecialchars($_GET['b']) : ''; ?>" 
                       placeholder="Nhập số">
            </div>
            
            <div class="form-group" id="group-n">
                <label for="n">n:</label>
                <input type="number" name="n" id="n" 
                       value="<?php echo (isset($_GET['n']) && $_GET['n'] !== '') ? htmlspecialchars($_GET['n']) : ''; ?>" 
                       placeholder="Nhập số">
            </div>
            
            <button type="submit">Tính toán</button>
        </form>
        
        <!-- Hiển thị kết quả -->
        <div class="result <?php echo isset($error) ? 'error' : ''; ?>">
            <?php
            // Xử lý switch-case theo action
            switch ($action) {
                case "max":
                    if ($a !== null && $b !== null) {
                        $result = max2($a, $b);
                        echo "<h3>Kết quả:</h3>";
                        echo "<p>Số lớn nhất giữa " . htmlspecialchars($a) . " và " . htmlspecialchars($b) . " là: <strong>" . htmlspecialchars($result) . "</strong></p>";
                    } else {
                        echo "<p class='error'>Vui lòng nhập đầy đủ a và b</p>";
                    }
                    break;
                
                case "min":
                    if ($a !== null && $b !== null) {
                        $result = min2($a, $b);
                        echo "<h3>Kết quả:</h3>";
                        echo "<p>Số nhỏ nhất giữa " . htmlspecialchars($a) . " và " . htmlspecialchars($b) . " là: <strong>" . htmlspecialchars($result) . "</strong></p>";
                    } else {
                        echo "<p class='error'>Vui lòng nhập đầy đủ a và b</p>";
                    }
                    break;
                
                case "prime":
                    if ($n !== null) {
                        $isPrime = isPrime($n);
                        echo "<h3>Kết quả:</h3>";
                        if ($isPrime) {
                            echo "<p>Số <strong>" . htmlspecialchars($n) . "</strong> là số nguyên tố</p>";
                        } else {
                            echo "<p>Số <strong>" . htmlspecialchars($n) . "</strong> không phải là số nguyên tố</p>";
                        }
                    } else {
                        echo "<p class='error'>Vui lòng nhập n</p>";
                    }
                    break;
                
                case "fact":
                    if ($n !== null) {
                        $result = factorial($n);
                        echo "<h3>Kết quả:</h3>";
                        if ($result === null) {
                            echo "<p class='error'>Giai thừa không xác định cho số âm</p>";
                        } else {
                            echo "<p>Giai thừa của <strong>" . htmlspecialchars($n) . "</strong> là: <strong>" . htmlspecialchars($result) . "</strong></p>";
                        }
                    } else {
                        echo "<p class='error'>Vui lòng nhập n</p>";
                    }
                    break;
                
                case "gcd":
                    if ($a !== null && $b !== null) {
                        $result = gcd((int)$a, (int)$b);
                        echo "<h3>Kết quả:</h3>";
                        echo "<p>Ước chung lớn nhất của " . htmlspecialchars($a) . " và " . htmlspecialchars($b) . " là: <strong>" . htmlspecialchars($result) . "</strong></p>";
                    } else {
                        echo "<p class='error'>Vui lòng nhập đầy đủ a và b</p>";
                    }
                    break;
                
                default:
                    echo "<h3>Chào mừng đến với LAB03 - Mini Utility!</h3>";
                    echo "<p>Vui lòng chọn một chức năng từ menu hoặc form phía trên để bắt đầu.</p>";
                    break;
            }
            ?>
        </div>
        
        <!-- Liên kết đến các bài khác -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            <h3>Các bài tập khác:</h3>
            <p>
                <a href="bai1_grade.php?score=8.2">Bài 1 - Phân loại điểm</a> |
                <a href="bai2_calc.php?a=10&b=3&op=mul">Bài 2 - Máy tính</a> |
                <a href="bai3_loops.php?n=25">Bài 3 - Vòng lặp</a>
            </p>
        </div>
    </div>
    
    <script>
        function updateForm() {
            const action = document.getElementById('action').value;
            const groupA = document.getElementById('group-a');
            const groupB = document.getElementById('group-b');
            const groupN = document.getElementById('group-n');
            
            // Ẩn tất cả các trường
            groupA.style.display = 'none';
            groupB.style.display = 'none';
            groupN.style.display = 'none';
            
            // Hiển thị các trường phù hợp
            if (action === 'max' || action === 'min' || action === 'gcd') {
                groupA.style.display = 'block';
                groupB.style.display = 'block';
            } else if (action === 'prime' || action === 'fact') {
                groupN.style.display = 'block';
            }
        }
        
        // Gọi hàm khi trang load
        updateForm();
        
        // Khi click vào input, tự động chọn toàn bộ text để dễ thay thế
        document.getElementById('a').addEventListener('focus', function() {
            this.select();
        });
        document.getElementById('b').addEventListener('focus', function() {
            this.select();
        });
        document.getElementById('n').addEventListener('focus', function() {
            this.select();
        });
    </script>
</body>
</html>

