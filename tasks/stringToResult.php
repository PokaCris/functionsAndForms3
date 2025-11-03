<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Из строки в пример</title>
</head>

<body>
    <div class="container my-4">
        <div class="row mt-4">
            <div class="col">
                <form method="POST" class="mb-4">
                    <div class="row mb-3 d-flex flex-column align-items-center gap-2">
                        <div class="col-md-8">
                            <label for="example" class="form-label">Введите пример:</label>
                            <input type="text" class="form-control" id="example" name="example" placeholder="Только однозначные числа и действия +, -, *, /" required>
                        </div>
                        <div class="col-md-8 mt-4"><button type="submit" class="btn btn-warning">Вычисление примера</button></div>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    function calculate($example)
                    {
                        $example = str_replace(' ', '', $example);

                        if (!preg_match('/^(?!.*[-+*\/]{2})(?!.*[-+*\/]$)(?![+*\/-])[0-9+*\/-]+$/', $example)) {
                            return "Ошибка: неверный формат выражения";
                        }

                        $numbers = [];
                        $operators = [];
                        $currentNumber = '';

                        for ($i = 0; $i < strlen($example); $i++) {
                            $char = $example[$i];

                            if (is_numeric($char)) {
                                $currentNumber .= $char;
                            } else {
                                if ($currentNumber !== '') {
                                    $num = (int)$currentNumber;
                                    if ($num > 9) {
                                        return "Ошибка: только однозначные числа от 0 до 9";
                                    }
                                    $numbers[] = $num;
                                    $currentNumber = '';
                                }
                                $operators[] = $char;
                            }
                        }

                        if ($currentNumber !== '') {
                            $num = (int)$currentNumber;
                            if ($num > 9) {
                                return "Ошибка: только однозначные числа от 0 до 9";
                            }
                            $numbers[] = $num;
                        }

                        if (count($numbers) !== count($operators) + 1) {
                            return "Ошибка: неправильное количество операторов";
                        }

                        $i = 0;
                        while ($i < count($operators)) {
                            if ($operators[$i] === '*' || $operators[$i] === '/') {
                                $left = $numbers[$i];
                                $right = $numbers[$i + 1];

                                if ($operators[$i] === '*') {
                                    $result = $left * $right;
                                } else {
                                    if ($right == 0) return "Ошибка: деление на ноль";
                                    $result = $left / $right;
                                }

                                array_splice($numbers, $i, 2, $result);
                                array_splice($operators, $i, 1);
                            } else {
                                $i++;
                            }
                        }

                        $result = $numbers[0];
                        for ($i = 0; $i < count($operators); $i++) {
                            if ($operators[$i] === '+') {
                                $result += $numbers[$i + 1];
                            } else {
                                $result -= $numbers[$i + 1];
                            }
                        }

                        return $result;
                    }

                    $example = $_POST['example'];
                    $result = calculate($example);

                    $alertClass = strpos($result, 'Ошибка:') === 0 ? 'alert-danger' : 'alert-success';

                    echo '<div class="alert ' . $alertClass . ' col-8 mb-3 mx-auto d-flex flex-column">';
                    echo '<h4>Результат:</h4>';
                    echo "<p class='fs-5 my-3'>Пример: $example = $result</p>";
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <div class="my-4 d-flex justify-content-end">
            <a href="/index.php" class="btn btn-secondary">Назад</a>
        </div>
    </div>
</body>

</html>