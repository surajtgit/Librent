<?php
function calculate($a, $b, $op = "add") {
    switch ($op) {
        case "add":
            $result = $a + $b;
            echo "Addition: $result";
            break;
        case "sub":
            $result = $a - $b;
            echo "Subtraction: $result";
            break;
        case "mul":
            $result = $a * $b;
            echo "Multiplication: $result";
            break;
        case "div":
            if ($b != 0)
                $result = $a / $b;
            else
                $result = "Cannot divide by zero";
            echo "Division: $result";
            break;
        default:
            echo "Invalid operation";
    }
}
?>
