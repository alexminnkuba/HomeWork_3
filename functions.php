<?php
function convertTemp( float $value, $fromSi, $toSi): float {
    $cels = 0;

    if($fromSi == "C") {
        $cels = $value;
    } elseif ($fromSi == "F") {
        $cels = ($value - 32) * 5 / 9;
    } elseif ($fromSi == "K") {
        $cels = $value - 273.15;
    }

    if($toSi == "C") {
        return round($cels, 2);
    } elseif ($toSi == "F") {
        return round(($cels * 9 / 5) + 32, 2);
    } elseif($toSi == "K") {
        return round($cels + 273.15, 2);
    }
}

function sortArray(array $arr, $sort_by, $direction): array {
    $array = $arr;

    if($sort_by == 'keys') {
        if($direction == 'asc') {
            ksort($array);
        } else {
            krsort($array);
        }
    } else {
        if($direction == 'asc') {
            asort($array);
        } else {
            arsort($array);
        }
    }
    return $array;
}

function printArray($arr, $space = "") {
    foreach ($arr as $key => $value) {
       if(is_array($value)) {
        echo $space . $key . " => <br>";
        printArray($value, $space . "       ");
       } else {
        echo $space . $key . " => " . $value . "<br>";
       }
    }
}
?>