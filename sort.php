<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сортировка массива</title>
    <link rel="stylesheet" href="sorts.css">
</head>
<body>
    <h1>Сортировка ассоциативного массива</h1>
    <form method='POST'>
        <label>Выбор сортировки (ключ или значение)</label>
        <select name='sort_by'>
            <option value='keys' <?php if(isset($_POST['sort_by']) && $_POST['sort_by'] == 'keys') echo 'selected'; ?>>По ключам</option>
            <option value='values' <?php if(isset($_POST['sort_by']) && $_POST['sort_by'] == 'values') echo 'selected'; ?>>По значениям</option>
        </select>
        <label name='direction'>Направление сортировки</label>
            <select name='direction'>
            <option value='asc' <?php if(isset($_POST['direction']) && $_POST['direction'] == 'asc') echo 'selected'; ?>>По возрастанию</option>
            <option value='desc' <?php if(isset($_POST['direction']) && $_POST['direction'] == 'desc') echo 'selected'; ?>>По убыванию</option>
        </select>
        <button type='submit' name='submit'>Отсортировать</button>
    </form>

    <?php
    $students = [
    "Иван"    => 4,
    "Мария"   => 5,
    "Пётр"    => 3,
    "Анна"    => 5,
    "Сергей"  => 2,
    "Ольга"   => 4
];
    require_once("functions.php");
    echo "<h2>Исходный массив:</h2>";
    echo "<pre>";
    print_r($students);
    echo "</pre>";

    if(isset($_POST['submit'])) {
        $sort_by = $_POST['sort_by'];
        $direction = $_POST['direction'];
  
    $sorted = sortArray($students, $sort_by, $direction);
    echo "<div class='result'>";
    echo "<h2>Отсортированный массив:</h2>";
    echo "<pre>";
    print_r($sorted);
    echo "</pre>";
    echo "</div>";
    }
    ?>
</body>
</html>