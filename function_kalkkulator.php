<?php
// ===== Function Kalkulator =====
function kalkulator($exp) {
    if (!preg_match('/^[0-9+\-.*\/() ]+$/', $exp)) {
        return "Input tidak valid!";
    }
    try {
        $hasil = eval("return ($exp);");
        return $hasil;
    } catch (Throwable $e) {
        return "Error!";
    }
}
?>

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
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 320px;
        }
        .display {
            width: 100%;
            height: 60px;
            text-align: right;
            padding: 10px;
            font-size: 24px;
            border: 2px solid #ccc;
            border-radius: 10px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        button {
            padding: 20px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            background: #4facfe;
            color: #fff;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background: #00c6fb;
        }
        .btn-equal {
            grid-column: span 2;
            background: #00b894;
        }
        .btn-equal:hover {
            background: #019875;
        }
        .btn-clear {
            background: #ff7675;
        }
        .btn-clear:hover {
            background: #d63031;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <form method="post">
            <input type="text" name="expression" class="display" 
                   value="<?php echo isset($_POST['expression']) ? htmlspecialchars($_POST['expression']) : ''; ?>" readonly>
            <div class="buttons">
                <button type="submit" name="expression" value="7">7</button>
                <button type="submit" name="expression" value="8">8</button>
                <button type="submit" name="expression" value="9">9</button>
                <button type="submit" name="expression" value="+">+</button>

                <button type="submit" name="expression" value="4">4</button>
                <button type="submit" name="expression" value="5">5</button>
                <button type="submit" name="expression" value="6">6</button>
                <button type="submit" name="expression" value="-">-</button>

                <button type="submit" name="expression" value="1">1</button>
                <button type="submit" name="expression" value="2">2</button>
                <button type="submit" name="expression" value="3">3</button>
                <button type="submit" name="expression" value=""></button>

                <button type="submit" name="expression" value="0">0</button>
                <button type="submit" name="expression" value=".">.</button>
                <button type="submit" name="expression" value="/">/</button>
                <button type="submit" name="clear" class="btn-clear">C</button>

                <button type="submit" name="hitung" class="btn-equal">=</button>
            </div>
        </form>
        <?php
        session_start();
        if (!isset($_SESSION['exp'])) {
            $_SESSION['exp'] = "";
        }

        if (isset($_POST['expression'])) {
            $_SESSION['exp'] .= $_POST['expression'];
        }

        if (isset($_POST['clear'])) {
            $_SESSION['exp'] = "";
        }

        if (isset($_POST['hitung'])) {
            $hasil = kalkulator($_SESSION['exp']);
            $_SESSION['exp'] = $hasil;
        }

        // Update display
        echo "<script>
            document.querySelector('.display').value = '".(isset($_SESSION['exp']) ? $_SESSION['exp'] : '')."';
        </script>";
        ?>
    </div>
</body>
</html>