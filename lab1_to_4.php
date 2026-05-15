<!DOCTYPE html>
<html>
<body>
    <h3>Lab 1: Basic If Statement</h3>
    <?php
        $age = 18;
        if ($age >= 18) {
            echo "You are eligible to vote.<br>";
        }
    ?>
    <hr>

    <h3>Lab 2, 3 & 4: Number, Grade, and Even/Odd Checker</h3>
    <form method="post" action="">
        Number (Lab 2 & 4): <input type="number" name="number" required><br><br>
        Grade (Lab 3): <input type="number" name="grade" required><br><br>
        <input type="submit" value="Check Results">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST['number'];
        $grade = $_POST['grade'];

        // Lab 2 Logic
        echo "<b>Lab 2 Result:</b> ";
        if ($num > 0) { echo "Positive number<br>"; } 
        elseif ($num < 0) { echo "Negative number<br>"; } 
        else { echo "Zero<br>"; }

        // Lab 3 Logic
        echo "<b>Lab 3 Result:</b> ";
        if ($grade >= 90 && $grade <= 100) { echo "Excellent<br>"; } 
        elseif ($grade >= 80 && $grade <= 89) { echo "Good<br>"; } 
        elseif ($grade >= 70 && $grade <= 79) { echo "Average<br>"; } 
        else { echo "Failed<br>"; }

        // Lab 4 Logic
        echo "<b>Lab 4 Result:</b> ";
        if ($num % 2 == 0) { echo "Even number<br>"; } 
        else { echo "Odd number<br>"; }
    }
    ?>
</body>
</html>