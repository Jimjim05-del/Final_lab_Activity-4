<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        <b>Lab 5: Largest of Three Numbers</b><br>
        Num 1: <input type="number" name="n1" required>
        Num 2: <input type="number" name="n2" required>
        Num 3: <input type="number" name="n3" required><br><br>

        <b>Lab 6: Password Checker</b><br>
        Password: <input type="password" name="pass" required><br><br>

        <b>Lab 7: Leap Year Checker</b><br>
        Year: <input type="number" name="year" required><br><br>

        <input type="submit" value="Check All">
    </form>
    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lab 5 Logic
        $n1 = $_POST['n1']; $n2 = $_POST['n2']; $n3 = $_POST['n3'];
        $largest = $n1;
        if ($n2 > $largest) { $largest = $n2; }
        if ($n3 > $largest) { $largest = $n3; }
        echo "<b>Lab 5:</b> The largest number is $largest.<br>";

        // Lab 6 Logic
        $pass = $_POST['pass'];
        echo "<b>Lab 6:</b> ";
        if ($pass === "admin123") { echo "Access Granted<br>"; } 
        else { echo "Access Denied<br>"; }

        // Lab 7 Logic
        $year = $_POST['year'];
        echo "<b>Lab 7:</b> ";
        if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
            echo "$year is a Leap Year.<br>";
        } else {
            echo "$year is NOT a Leap Year.<br>";
        }
    }
    ?>
</body>
</html>