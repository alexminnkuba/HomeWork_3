<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вывод массива</title>
</head>
<body>
    <?php
    $arr = [
    "var1" => 100,
    "schoolars" => [
        "pv315" => [
            "0" => "Sergey",
            "1" => "Mary",
            "2" => "Sergey"
        ],
        "pv316" => [
            "0" => "Ivan",
            "1" => "Anna"
        ]
    ],
    "global_num" => 673,
    "pv315" => [
        "0" => "Sergey",
        "1" => "Mary",
        "2" => "Sergey"
    ],
    "pv317" => [
        "0" => "Alex",
        "1" => "Olga",
        "2" => "Dmitry"
    ]
];

require_once("functions.php");
echo "<pre>";
printArray($arr);
echo "</pre>";
    ?>
</body>
</html>