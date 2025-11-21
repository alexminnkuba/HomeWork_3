<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конвертер температуры</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <div class="container">
        <h2>Конвертер температуры</h2>
        <form method="POST">
            <input type="text" name="value" placeholder="Введите температуру" required>
            <label>Из (ед. измерения): </label>
            <select name="from" required>
                <option value="C">Цельсий (°С)</option>
                <option value="F">Фаренгейт (°F)</option>
                <option value="K">Кельвин (K)</option>
            </select>
            <label>В (ед. измерения): </label>
            <select name="to" required>
                <option value="C">Цельсий (°С)</option>
                <option value="F">Фаренгейт (°F)</option>
                <option value="K">Кельвин (K)</option>
            </select>
            <button type="submit">Конвертировать</button>
        </form>
    </div>
    <?php
require_once("functions.php");
if($_POST) {
    $value = floatval($_POST['value']);
    $from = $_POST['from'];
    $to = $_POST['to'];

    $result = convertTemp($value, $from, $to);

    echo "<div class='result'>";
    echo $value.'°'.$from.' = '.$result.'°'.$to;
    echo "</div>";
}
?>
</body>
</html>

