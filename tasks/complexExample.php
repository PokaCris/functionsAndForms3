<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Сложные примеры</title>
</head>

<body>
    <div class="container my-4">
        <div class="row mt-4">
            <div class="col">
                <form method="POST" class="mb-4">
                    <div class="row mb-3 d-flex flex-column align-items-center gap-2">
                        <div class="col-md-8">
                            <label for="example" class="form-label">Введите пример:</label>
                            <input type="text" class="form-control" id="example" name="example" placeholder="Многозначные числа, действия +, -, *, / и использование скобок" required>
                        </div>
                        <div class="col-md-8 mt-4"><button type="submit" class="btn btn-warning">Вычисление примера</button></div>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    function calculate($example)
                    {
                        $example = str_replace(' ', '', $example);

                        if (!preg_match('/^[0-9+*\/()-.]+$/', $example)) {
                            return "Ошибка: недопустимые символы в выражении";
                        }

                        while (preg_match('/\(([^()]+)\)/', $example, $matches)) {
                            $innerResult = calculate($matches[1]);
                            if (is_string($innerResult) && str_starts_with($innerResult, 'Ошибка:')) {
                                return $innerResult;
                            }
                            $example = str_replace('(' . $matches[1] . ')', $innerResult, $example);
                        }

                        return calculateSimple($example);
                    }

                    function calculateSimple($example)
                    {
                        $tokens = [];
                        $i = 0;
                        $length = strlen($example);

                        while ($i < $length) {
                            if (
                                is_numeric($example[$i]) ||
                                ($example[$i] === '-' &&
                                    ($i === 0 || in_array($example[$i - 1], ['+', '-', '*', '/'])))
                            ) {
                                $number = '';
                                if ($example[$i] === '-') {
                                    $number .= '-';
                                    $i++;
                                }
                                while ($i < $length && (is_numeric($example[$i]) || $example[$i] === '.')) {
                                    $number .= $example[$i];
                                    $i++;
                                }
                                $tokens[] = $number;
                            } else if (in_array($example[$i], ['+', '-', '*', '/'])) {
                                $tokens[] = $example[$i];
                                $i++;
                            } else {
                                return "Ошибка: недопустимый символ '{$example[$i]}'";
                            }
                        }

                        $numbers = [];
                        $operators = [];

                        if (count($tokens) === 0 || !is_numeric($tokens[0])) {
                            return "Ошибка: выражение должно начинаться с числа";
                        }

                        $numbers[] = (float)$tokens[0];

                        for ($i = 1; $i < count($tokens); $i += 2) {
                            if ($i + 1 >= count($tokens)) {
                                return "Ошибка: неправильный формат выражения";
                            }

                            $operator = $tokens[$i];
                            $number = $tokens[$i + 1];

                            if (!in_array($operator, ['+', '-', '*', '/'])) {
                                return "Ошибка: ожидался оператор, получено '$operator'";
                            }

                            if (!is_numeric($number)) {
                                return "Ошибка: ожидалось число после оператора, получено '$number'";
                            }

                            $operators[] = $operator;
                            $numbers[] = (float)$number;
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

                    $alertClass = str_starts_with($result, 'Ошибка:') ? 'alert-danger' : 'alert-success';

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