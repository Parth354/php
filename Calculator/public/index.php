<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Calculator\Calculator;
use App\Calculator\Operations\AddOperation;
use App\Calculator\Operations\MultiplyOperation;
use App\Calculator\Operations\DivideOperation;
use App\Calculator\Exception\DivisionByZeroException;
use App\Calculator\Operations\SubtractOperation;

$result ??= '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $a = (float) $_POST['number1'];
        $b = (float) $_POST['number2'];

        $operationMap = [
            '+' => new AddOperation(),
            '/' => new DivideOperation(),
            '*' => new MultiplyOperation(),
            '-' => new SubtractOperation()
        ];
        $operationKey = $_POST['operator'];
        $calculator = new Calculator();

        if ($operationKey === '') {
            $result = "Invalid Format";
        } else {
            $result = $calculator->calculate(
                $operationMap[$operationKey],
                $a,
                $b
            );
        }
    } catch (DivisionByZeroException $e) {
        $result = $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Calculator in PHP</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="calculator">
        <div class="display" id="display">
            <?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <form method="POST" id="cal-form">
            <input type="hidden" name="number1" id="number1">
            <input type="hidden" name="number2" id="number2">
            <input type="hidden" name="operator" id="operator">

            <div class="buttons">
                <button type="button" data-value="7">7</button>
                <button type="button" data-value="8">8</button>
                <button type="button" data-value="9">9</button>
                <button type="button" data-op="/">/</button>

                <button type="button" data-value="4">4</button>
                <button type="button" data-value="5">5</button>
                <button type="button" data-value="6">6</button>
                <button type="button" data-op="*">*</button>

                <button type="button" data-value="1">1</button>
                <button type="button" data-value="2">2</button>
                <button type="button" data-value="3">3</button>
                <button type="button" data-op="-">-</button>

                <button type="button" data-value="0" class="zero">0</button>
                <button type="button" id="clear">C</button>
                <button type="submit" class="equals">=</button>
                <button type="button" data-op="+">+</button>
            </div>
        </form>
    </div>
    <script src="app.js"></script>
</body>

</html>