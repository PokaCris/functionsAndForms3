<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Число и степень</title>
</head>

<body>
    <div class="container my-4">
        <div class="row mt-4">
            <div class="col">
                <form method="POST" class="mb-4">
                    <div class="row mb-3 d-flex flex-column align-items-center gap-2">
                        <div class="col-md-8">
                            <label for="number" class="form-label">Введите число:</label>
                            <input type="number" class="form-control" id="number" name="number" required>
                        </div>
                        <div class="col-md-8">
                            <label for="power" class="form-label">Введите степень:</label>
                            <input type="number" class="form-control" id="power" name="power" required>
                        </div>
                        <div class="col-md-8 mt-4"><button type="submit" class="btn btn-warning">Вывести число в степени</button></div>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    function power($base, $exponent) {
                        if($exponent == 0) {
                            return 1;
                        }

                        if($exponent < 0) {
                            return 1 / power($base, -$exponent);
                        }

                        return pow($base, $exponent);
                    }

                    $base = (int)$_POST['number'];
                    $exponent = (int)$_POST['power'];

                    $resultNumber = power($base, $exponent);

                    echo '<div class="alert alert-success col-8 mb-3 mx-auto d-flex flex-column ">';
                    echo '<h4>Результат:</h4>';
                    echo "<p class='fs-5 my-3'>
                    {$base} ^ {$exponent} = {$resultNumber}</p>";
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