<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number Analyzer | Result</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <main class="page-shell">
        <section class="result-card">
            <div class="eyebrow">PHP PROJECTS | FUNCTIONS</div>
            <h1>Number Analyzer</h1>
            <p class="intro">Exercise result</p>

            <div class="result-output">
                <?php
                $value = $_REQUEST["value"] ?? "";
                $operation = $_REQUEST["operation"] ?? "";

                if ($value === "") {
                    echo "Input can't be empty!";
                } else {
                    switch ($operation) {

                        case "prime":
                            // Prime Number Detector — org_log
                            $isPrime = ($value > 1);
                            for ($i = 2; $i <= $value / 2; $i++) {
                                if ($value % $i == 0) {
                                    $isPrime = false;
                                    break;
                                }
                            }
                            echo $isPrime ? "$value is a prime number!" : "$value isn't a prime number!";
                            break;

                        case "reverse":
                            // Reverse Number / Text — org_log
                            $reversed = strrev($value);
                            echo $reversed;
                            break;

                        case "tables":
                            // Multiplication Tables — org_log
                            if (is_numeric($value)) {
                                for ($i = 1; $i <= $value; $i++) {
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
                                echo "Enter a valid number!";
                            }
                            break;

                        case "frequency":
                            // Digit Frequency Counter — org_log
                            $clean_number = str_replace(' ', '', $value);
                            if ($clean_number !== '') {
                                echo "<strong>Inside " . $value . ":</strong><br>";

                                $n_Array = str_split($clean_number);

                                $frequency = array_count_values($n_Array);

                                foreach ($frequency as $element => $count) {
                                    echo $element . " appears " . $count . " time" . "<br>";
                                }
                            } else {
                                echo "Input cannot be empty!";
                            }
                            break;

                        case "grade":
                            // Grade Calculator — org_log
                            if ($value <= 100) {
                                if ($value >= 95) {
                                    echo "Excellent! You got A+";
                                } else if ($value >= 80) {
                                    echo "Very Good! You got A";
                                } else if ($value >= 65) {
                                    echo "Need to improve! You got A-";
                                } else if ($value < 50) {
                                    echo "Better Luck next time! You got B";
                                } else {
                                    echo "You have Failed!";
                                }
                            } else {
                                echo "Grade cannot exceed 100.";
                            }
                            break;

                        default:
                            echo "Please select an exercise from the home page.";
                    }
                }
                ?>
            </div>

            <a class="back-button" href="../index.php">← Back to exercises</a>
        </section>
    </main>
</body>

</html>