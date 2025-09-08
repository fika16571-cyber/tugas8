<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Switch PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .calculator {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
        }
        .calculator h2 {
            margin-bottom: 20px;
            color: #444;
        }
        input, select {
            padding: 12px;
            font-size: 16px;
            margin: 8px 0;
            width: 90%;
            border: 2px solid #ccc;
            border-radius: 10px;
            outline: none;
        }
        input[type="submit"] {
            background: #ff7675;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #d63031;
        }
        .result {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            background: #f9f9f9;
            padding: 12px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Switch</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required>
            <select name="operator" required>
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">×</option>
                <option value="/">÷</option>
            </select>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required>
            <br>
            <input type="submit" name="hitung" value="Hitung">
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $a = $_POST['angka1'];
            $b = $_POST['angka2'];
            $op = $_POST['operator'];
            $hasil = 0;

            switch ($op) {
                case "+":
                    $hasil = $a + $b;
                    break;
                case "-":
                    $hasil = $a - $b;
                    break;
                case "*":
                    $hasil = $a * $b;
                    break;
                case "/":
                    if ($b == 0) {
                        $hasil = "Tidak bisa dibagi 0!";
                    } else {
                        $hasil = $a / $b;
                    }
                    break;
                default:
                    $hasil = "Operator tidak dikenal!";
            }

            echo "<div class='result'>Hasil: $hasil</div>";
        }
        ?>
    </div>
</body>
</html>
















