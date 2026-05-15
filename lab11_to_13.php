<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        <b>Lab 11: Day of Week (1-7)</b><br>
        Number: <input type="number" min="1" max="7" name="day"><br><br>

        <b>Lab 12: Grade Letter (A, B, C, D, F)</b><br>
        Grade: <input type="text" maxlength="1" name="letter"><br><br>

        <b>Lab 13: Simple Calculator</b><br>
        Num 1: <input type="number" name="c1">
        Num 2: <input type="number" name="c2">
        Operator (+, -, *, /): <input type="text" maxlength="1" name="op"><br><br>

        <input type="submit" value="Process Switch Statements">
    </form>
    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lab 11 Logic
        echo "<b>Lab 11:</b> ";
        switch ($_POST['day']) {
            case 1: echo "Monday<br>"; break;
            case 2: echo "Tuesday<br>"; break;
            case 3: echo "Wednesday<br>"; break;
            case 4: echo "Thursday<br>"; break;
            case 5: echo "Friday<br>"; break;
            case 6: echo "Saturday<br>"; break;
            case 7: echo "Sunday<br>"; break;
            default: echo "Invalid Day<br>";
        }

        // Lab 12 Logic
        echo "<b>Lab 12:</b> ";
        switch (strtoupper($_POST['letter'])) {
            case 'A': echo "Excellent<br>"; break;
            case 'B': echo "Good<br>"; break;
            case 'C': echo "Average<br>"; break;
            case 'D': echo "Passing<br>"; break;
            case 'F': echo "Failed<br>"; break;
            default: echo "Invalid Grade<br>";
        }

        // Lab 13 Logic
        echo "<b>Lab 13:</b> ";
        $c1 = $_POST['c1']; $c2 = $_POST['c2']; $op = $_POST['op'];
        switch ($op) {
            case '+': echo "Result: " . ($c1 + $c2) . "<br>"; break;
            case '-': echo "Result: " . ($c1 - $c2) . "<br>"; break;
            case '*': echo "Result: " . ($c1 * $c2) . "<br>"; break;
            case '/': 
                if($c2 != 0) echo "Result: " . ($c1 / $c2) . "<br>"; 
                else echo "Cannot divide by zero<br>"; 
                break;
            default: echo "Invalid Operator<br>";
        }
    }
    ?>
</body>
</html>