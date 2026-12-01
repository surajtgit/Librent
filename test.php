<?php
$choice = $_POST["choice"];
$arr1 = array("a"=>10, "b"=>25, "c"=>15, "d"=>8, "e"=>20);
$arr2 = array("f"=>15, "g"=>8, "h"=>30, "i"=>25);

echo "<h3>Original Array 1:</h3>";
print_r($arr1);
echo "<br><br>";

switch ($choice) {
    case 1:
        echo "<h3>a) Sort by values (changing keys)</h3>";
        asort($arr1);
        echo "Ascending order: ";
        print_r($arr1);
        echo "<br>";
        arsort($arr1);
        echo "Descending order: ";
        print_r($arr1);
        break;

    case 2:
        echo "<h3>b) Sort by values (keep keys)</h3>";
        $temp = $arr1;
        asort($temp);
        print_r($temp);
        break;

    case 3:
        echo "<h3>c) Filter odd elements</h3>";
        $filtered = array_filter($arr1, function($val) {
            return $val % 2 != 0;
        });
        print_r($filtered);
        break;

    case 4:
        echo "<h3>d) Sort multiple arrays</h3>";
        $names = array("Suraj", "Ajay", "Ravi", "Vikas");
        $marks = array(60, 85, 75, 90);
        array_multisort($marks, SORT_DESC, $names);
        echo "Sorted by marks:<br>";
        print_r($names);
        echo "<br>";
        print_r($marks);
        break;

    case 5:
        echo "<h3>e) Merge arrays</h3>";
        $merged = array_merge($arr1, $arr2);
        print_r($merged);
        break;

    case 6:
        echo "<h3>f) Intersection of arrays</h3>";
        $inter = array_intersect($arr1, $arr2);
        print_r($inter);
        break;

    case 7:
        echo "<h3>g) Union of arrays</h3>";
        $union = $arr1 + $arr2;
        print_r($union);
        break;

    case 8:
        echo "<h3>h) Set difference of arrays</h3>";
        $diff = array_diff($arr1, $arr2);
        print_r($diff);
        break;

    default:
        echo "Invalid choice!";
}
?>
