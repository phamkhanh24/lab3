<?php
// bai3_loops.php - Vòng lặp

$n = isset($_GET["n"]) ? (int)$_GET["n"] : 25;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3 - Vòng lặp</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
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
                radial-gradient(circle at 20% 50%, rgba(250, 112, 154, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            z-index: -1;
        }
        
        h1 {
            color: #2d3748;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-align: center;
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            padding: 20px;
        }
        
        table {
            border-collapse: collapse;
            margin: 20px auto;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        table, th, td {
            border: 1px solid #e2e8f0;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: center;
        }
        
        th {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            font-weight: 700;
            font-size: 1.1em;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #fff5f7;
            transition: background-color 0.3s ease;
        }
        
        .section {
            margin: 30px auto;
            max-width: 900px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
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
            font-size: 1.8em;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #fee140;
        }
        
        .section p {
            font-size: 1.1em;
            line-height: 1.8;
            color: #2d3748;
            margin: 10px 0;
        }
        
        form {
            margin: 20px 0;
            padding: 25px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 10px;
        }
        
        label {
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1em;
            margin-right: 10px;
        }
        
        input[type="number"] {
            padding: 12px 15px;
            width: 200px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: white;
        }
        
        input[type="number"]:focus {
            outline: none;
            border-color: #fee140;
            box-shadow: 0 0 0 3px rgba(254, 225, 64, 0.1);
            transform: translateY(-2px);
        }
        
        button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(250, 112, 154, 0.4);
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(250, 112, 154, 0.6);
        }
        
        .nav-links {
            margin: 40px auto;
            max-width: 900px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.95);
            border-top: 2px solid #e2e8f0;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .nav-links h3 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        
        .nav-links a {
            color: #fa709a;
            text-decoration: none;
            margin: 0 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 5px;
        }
        
        .nav-links a:hover {
            color: #fee140;
            background: rgba(250, 112, 154, 0.1);
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2em;
            }
            
            .section {
                padding: 20px;
            }
            
            table {
                font-size: 0.9em;
            }
            
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <h1>Bài 3 - Vòng lặp</h1>
    
    <!-- Phần A: Bảng cửu chương -->
    <div class="section">
        <h2>A. Bảng cửu chương (1-9)</h2>
        <table>
            <tr>
                <th>×</th>
                <?php
                // In tiêu đề cột
                for ($j = 1; $j <= 9; $j++) {
                    echo "<th>" . $j . "</th>";
                }
                ?>
            </tr>
            <?php
            // Vòng lặp for lồng nhau để tạo bảng cửu chương
            for ($i = 1; $i <= 9; $i++) {
                echo "<tr>";
                echo "<th>" . $i . "</th>"; // Tiêu đề hàng
                for ($j = 1; $j <= 9; $j++) {
                    echo "<td>" . ($i * $j) . "</td>";
                }
                echo "</tr>";
            }
            ?>
        </table>
    </div>
    
    <!-- Phần B: Tổng các chữ số -->
    <div class="section">
        <h2>B. Tổng các chữ số của số n</h2>
        <?php
        // Nhận số n từ URL, mặc định là 12345
        $testNumber = isset($_GET["n"]) ? (int)$_GET["n"] : 12345;
        $sum = 0;
        $num = abs($testNumber); // Lấy giá trị tuyệt đối để xử lý số âm
        
        // Sử dụng while loop để tính tổng các chữ số
        while ($num > 0) {
            $digit = $num % 10;
            $sum += $digit;
            $num = (int)($num / 10);
        }
        
        echo "<p>Số n = " . $testNumber . "</p>";
        echo "<p>Tổng các chữ số = " . $sum . "</p>";
        ?>
    </div>
    
    <!-- Phần C: In số lẻ từ 1 đến N -->
    <div class="section">
        <h2>C. In số lẻ từ 1 đến N (sử dụng continue và break)</h2>
        <?php
        echo "<p>N = " . $n . "</p>";
        echo "<p>Các số lẻ: ";
        
        // In số lẻ từ 1 đến N, dùng continue để bỏ qua số chẵn, break nếu > 15
        $first = true;
        for ($i = 1; $i <= $n; $i++) {
            // Dùng break để dừng sớm nếu số > 15
            if ($i > 15) {
                break;
            }
            
            // Dùng continue để bỏ qua số chẵn
            if ($i % 2 == 0) {
                continue;
            }
            
            if (!$first) {
                echo ", ";
            }
            echo $i;
            $first = false;
        }
        echo "</p>";
        ?>
    </div>
    
    <!-- Form nhập số n -->
    <div class="section">
        <h2>Nhập số n để test</h2>
        <form method="GET" action="">
            <label for="n">Nhập số n:</label>
            <input type="number" name="n" id="n" 
                   value="<?php echo isset($_GET['n']) && $_GET['n'] !== '' ? htmlspecialchars($_GET['n']) : '0'; ?>" 
                   placeholder="Nhập số">
            <button type="submit">Xem kết quả</button>
        </form>
    </div>
    
    <p><a href="?n=25">Test với n=25</a> | <a href="?n=10">Test với n=10</a></p>
    
    <!-- Liên kết đến các bài khác -->
    <div class="nav-links">
        <h3>Các bài tập khác:</h3>
        <p>
            <a href="index.php">Trang chủ</a> |
            <a href="bai1_grade.php">Bài 1 - Phân loại điểm</a> |
            <a href="bai2_calc.php">Bài 2 - Máy tính</a>
        </p>
    </div>
    
    <script>
        // Tự động chọn text khi click vào input nếu giá trị là 0
        document.getElementById('n').addEventListener('focus', function() {
            if (this.value === '0') {
                this.select();
            }
        });
    </script>
</body>
</html>

