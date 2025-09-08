<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .calculator {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
        }
        .calculator h2 {
            margin-bottom: 15px;
            color: #333;
        }
        .calculator input[type="text"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            font-size: 18px;
            border: 2px solid #ccc;
            border-radius: 10px;
            outline: none;
            text-align: right;
        }
        .calculator input[type="submit"] {
            background: #4facfe;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        .calculator input[type="submit"]:hover {
            background: #00c6fb;
        }
        .result {
            margin-top: 15px;
            padding: 12px;
            background: #f1f1f1;
            border-radius: 10px;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator PHP</h2>
        <form method="post">
            <input type="text" name="expression" placeholder="Masukkan ekspresi (cth: 2+3*4)" 
                   value="<?php echo isset($_POST['expression']) ? htmlspecialchars($_POST['expression']) : ''; ?>">
            <br>
            <input type="submit" name="hitung" value="Hitung">
        </form>
        <?php
        if (isset($_POST['hitung'])) {
            $exp = $_POST['expression'];
            // Amankan input: hanya angka dan operator
            if (preg_match('/^[0-9+\-.*\/() ]+$/', $exp)) {
                try {
                    // Hitung dengan eval
                    $hasil = eval("return ($exp);");
                    echo "<div class='result'>Hasil: $hasil</div>";
                } catch (Throwable $e) {
                    echo "<div class='result'>Ekspresi tidak valid</div>";
                }
            } else {
                echo "<div class='result'>Input tidak valid!</div>";
            }
        }
        ?>
    </div>
</body>
</html>