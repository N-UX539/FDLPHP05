<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number Analyzer</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <div class="num_form">
        <form action="./operations/core.php" method="POST">
            <select name="operation" aria-label="Select an operation" required>
                <option value="" selected disabled>Select an operation...</option>
                <option value="prime">Prime Number Detector</option>
                <option value="reverse">Reverse Number / Text</option>
                <option value="tables">Multiplication Tables</option>
                <option value="frequency">Digit Frequency Counter</option>
                <option value="grade">Grade Calculator</option>
            </select>

            <input type="text" name="value" placeholder="Input Number....." required>
            <button type="submit">Run</button>
        </form>
    </div>
</body>

</html>
