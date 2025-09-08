<?php
// calculator.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = isset($_POST['a']) ? (float)$_POST['a'] : 0;
    $b = isset($_POST['b']) ? (float)$_POST['b'] : 0;
    $operation = $_POST['operation'] ?? 'add';

    $operations = [
        'add' => fn($a, $b) => $a + $b,
        'subtract' => fn($a, $b) => $a - $b,
        'multiply' => fn($a, $b) => $a * $b,
        'divide' => fn($a, $b) => $b != 0 ? $a / $b : 'Error: Division by zero'
    ];

    $result = isset($operations[$operation])
        ? $operations[$operation]($a, $b)
        : 'Error: Invalid operation';

    echo $result;
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP AJAX Calculator</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f7f7;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .calculator {
      background: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      width: 300px;
    }
    h2 {
      margin-bottom: 20px;
      color: #333;
    }
    input, select, button {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ddd;
      border-radius: 5px;
    }
    button {
      background: #007bff;
      color: #fff;
      border: none;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
    .result {
      margin-top: 15px;
      font-size: 18px;
      font-weight: bold;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="calculator">
    <h2>AJAX Calculator</h2>
    <form id="calcForm">
      <input type="number" name="a" id="a" step="any" placeholder="First number" required>
      <input type="number" name="b" id="b" step="any" placeholder="Second number" required>
      <select name="operation" id="operation">
        <option value="add">Add</option>
        <option value="subtract">Subtract</option>
        <option value="multiply">Multiply</option>
        <option value="divide">Divide</option>
      </select>
      <button type="submit">Calculate</button>
    </form>
    <div class="result" id="result">Result: -</div>
  </div>

  <script>
    const form = document.getElementById('calcForm');
    const resultDiv = document.getElementById('result');

    form.addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(form);

      const response = await fetch('calculator.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.text();
      resultDiv.textContent = 'Result: ' + result;
    });
  </script>
</body>
</html>
