<?php
function make_assoc($str) {
    $arr = [];
    $pairs = explode(',', $str);
    foreach ($pairs as $p) {
        $kv = explode(':', $p);
        if (count($kv) == 2) {
            $arr[trim($kv[0])] = (int)trim($kv[1]);
        }
    }
    return $arr;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $arr1 = make_assoc($_POST['arr1']);
    $arr2 = make_assoc($_POST['arr2']);
    $choice = $_POST['choice'];

    switch($choice) {
        case 1:
            sort($arr1);
            echo "Sorted Asc (keys changed):<br>";
            print_r($arr1);
            break;
        case 2:
            rsort($arr1);
            echo "Sorted Desc (keys changed):<br>";
            print_r($arr1);
            break;
        case 3:
            asort($arr1);
            echo "Sorted Asc (keys kept):<br>";
            print_r($arr1);
            break;
        case 4:
            arsort($arr1);
            echo "Sorted Desc (keys kept):<br>";
            print_r($arr1);
            break;
        case 5:
            $odd = array_filter($arr1, function($v){ return $v % 2 != 0; });
            echo "Odd elements:<br>";
            print_r($odd);
            break;
        case 6:
            $a1 = [4,2,9];
            $a2 = [1,8,3];
            array_multisort($a1, $a2);
            echo "Array 1:<br>"; print_r($a1);
            echo "<br>Array 2:<br>"; print_r($a2);
            break;
        case 7:
            $merged = array_merge($arr1, $arr2);
            echo "Merged Array:<br>";
            print_r($merged);
            break;
        case 8:
            $intersect = array_intersect($arr1, $arr2);
            echo "Intersection:<br>";
            print_r($intersect);
            break;
        case 9:
            $union = $arr1 + $arr2;
            echo "Union:<br>";
            print_r($union);
            break;
        case 10:
            $diff = array_diff($arr1, $arr2);
            echo "Difference:<br>";
            print_r($diff);
            break;
        default:
            echo "Invalid choice!";
    }
} else {
    echo "<h3>Please open <a href='menu.html'>menu.html</a> and submit the form.</h3>";
}
?>
