<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number Analyzer</title>
    <!-- <link rel="stylesheet" href="../style.css"> -->
</head>

<body style="display: block;">
    <?php
    echo "<pre/>";

    $number = $_REQUEST["number"];
    // $isPrime = ($number > 1);
    // for ($i = 2; $i <= $number / 2; $i++) {
    //     if ($number % $i == 0) {
    //         $isPrime = false;
    //         break;
    //     }
    // }
    // echo $isPrime ? "$number is a prime number!" : "$number isn't a prime number!";

    // $word = $_REQUEST["number"];
    // $reversed = strrev($word);
    // echo $reversed;

    if (is_numeric($number)) {
        for ($i = 1; $i <= $number; $i++) {
            echo "<strong>Table of " . $i . ":</strong><br>";
            echo "<table>";

            for ($j = 1; $j <= 10; $j++) {
                echo "<tr>";
                echo "<td>" . $i . "</td>";
                echo "<td>x</td>";
                echo "<td>" . $j . "</td>";
                echo "<td>=</td>";
                echo "<td>" . ($i * $j) . "</td>";
                echo "</tr>";
            }

            echo "</table><br>";
        }
    } else {
        echo "Give a valid number!";
    }

    // if ($number <= 100) {
    //     if ($number >= 95) {
    //         echo "Excellent! You got A+";
    //     } else if ($number >= 80) {
    //         echo "Very Good! You got A";
    //     } else if ($number >= 65) {
    //         echo "Need to improve! You got A-";
    //     } else if ($number < 50) {
    //         echo "Better Luck next time! You got B";
    //     } else {
    //         echo "You have Failed!";
    //     }
    // } else {
    //     echo "Grade can't be greater than 100!";
    // }
    ?>

    <!-- <h1>$number_</h1> -->
</body>

</html>