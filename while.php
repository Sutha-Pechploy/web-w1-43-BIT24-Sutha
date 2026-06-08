 <<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f8f9fa;
            color: #333;
            max-width: 500px;
            margin: 40px auto;
            padding: 20px;
        }
        /* ตกแต่งลิงก์เมนู */
        .nav-links {
            margin-bottom: 25px;
            text-align: center;
        }
        .nav-links a {
            text-decoration: none;
            color: #6c757d;
            margin: 0 10px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: #0d6efd;
        }
        /* ตกแต่งหัวข้อหลัก */
        h1 {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }
        /* ตกแต่งฟอร์มกรอกข้อมูล */
        form {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }
        label {
            font-size: 0.95rem;
            font-weight: 500;
            color: #495057;
            display: block;
            margin-bottom: 8px;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
            margin-bottom: 15px;
        }
        input[type="number"]:focus {
            border-color: #0d6efd;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #0b5ed7;
        }
        /* ตกแต่งส่วนแสดงผลลัพธ์สูตรคูณ */
        .result-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            line-height: 1.8;
            font-size: 1.05rem;
        }
        .result-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #0d6efd;
            border-bottom: 2px solid #f1f3f5;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
</head>
<body>
    <a href="index.php"> Forloop</a>
    <a href="While.php">While loop</a>
    <?php
        echo "<h1 style='color:blue'>งานที่ 1 สุธา เพ็ชรพลอย BIT.2/4 เลขที่ 41</h1>";
    ?>

    <form action="">
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="">
        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET["num"])){
            $num = $_GET["num"];

            echo " สูตรคูณแม่ " . $num . "<br>";

            // 1. กำหนดค่าเริ่มต้น
            $i = 1; 
            
            // 2. เงื่อนไขสิ้นสุด (ทำซ้ำเมื่อ $i น้อยกว่าหรือเท่ากับ 12)
            while($i <= 12){
                echo $num . "x" . $i . " = " . ($num * $i) . "<br>";
                
                // 3. เพิ่มทีละ 1
                $i++; 
            }
        }  
    ?>
    
</body>
</htm