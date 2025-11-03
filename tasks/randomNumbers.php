<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Рандомные числа</title>
</head>

<body>
    <div class="container my-4">
        <div class="row mt-4">
            <div class="col">
                <form method="POST" class="mb-4">
                    <div class="row mb-3 d-flex flex-column align-items-center gap-2">
                        <div class="col-md-8">
                            <label for="number" class="form-label">Введите количество элементов:</label>
                            <input type="number" class="form-control" id="number" name="number" min="1" required>
                        </div>
                        <div class="col-md-8">
                            <label for="number_min" class="form-label">Введите минимальное число:</label>
                            <input type="number" class="form-control" id="number_min" name="number_min" required>
                        </div>
                        <div class="col-md-8">
                            <label for="number_max" class="form-label">Введите максимальное число:</label>
                            <input type="number" class="form-control" id="number_max" name="number_max" required>
                        </div>
                        <div class="col-md-8 mt-4"><button type="submit" class="btn btn-warning">Вывести рандомные числа</button></div>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    function generateRandomArray($count_elem, $min_val, $max_val)
                    {
                        if ($min_val > $max_val) {
                            [$min_val, $max_val] = [$max_val, $min_val];
                        }

                        $randomArray = [];

                        for ($i = 0; $i < $count_elem; $i++) {
                            $randomNumber = rand($min_val, $max_val);
                            $randomArray[] = $randomNumber;
                        }
                        return $randomArray;
                    }

                    $count_elem = (int)$_POST['number'];
                    $min_val = (int)$_POST['number_min'];
                    $max_val = (int)$_POST['number_max'];

                    $resultArray = generateRandomArray($count_elem, $min_val, $max_val);

                    echo '<div class="alert alert-success col-8 mb-3 mx-auto d-flex flex-column ">';
                    echo '<h4>Результат:</h4>';
                    echo "<p class='fs-5 my-3'>Count numbers: {$count_elem}</p> 
                    <p>Minimum numbers: {$min_val}</p>
                    <p>Maximum numbers: {$max_val}</p> 
                    <p>Output: " . implode(', ', $resultArray) . "</p>";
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