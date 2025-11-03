<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Меняем ссылки местами</title>
</head>

<body>
    <div class="container my-4">
        <div class="row mt-4">
            <div class="col">
                <form method="POST" class="mb-4">
                    <div class="row mb-3 d-flex flex-column align-items-center gap-2">
                        <div class="col-md-8">
                            <label for="firstNumber" class="form-label">Первое число:</label>
                            <input type="number" class="form-control" id="firstNumber" name="firstNumber" required>
                        </div>
                        <div class="col-md-8">
                            <label for="secondNumber" class="form-label">Второе число:</label>
                            <input type="number" class="form-control" id="secondNumber" name="secondNumber" required>
                        </div>
                        <div class="col-md-8 mt-4"><button type="submit" class="btn btn-warning">Поменять местами</button></div>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                    function swap(&$num1, &$num2)
                    {
                        [$num1, $num2] = [$num2, $num1];
                    }

                    $num1 = (int)$_POST['firstNumber'];
                    $num2 = (int)$_POST['secondNumber'];

                    $originalNum1 = $num1;
                    $originalNum2 = $num2;

                    swap($num1, $num2);

                    echo '<div class="alert alert-success col-8 mb-3 mx-auto d-flex flex-column ">';
                    echo '<h4>Результат:</h4>';
                    echo "<p class='fs-5 my-3'>First: {$originalNum1}; Second: {$originalNum2}</p>";
                    echo "<p class='fs-5 my-3'>First: {$num1}; Second: {$num2}</p>";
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