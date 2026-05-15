<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        <b>Lab 14: Menu Selection (1=Add, 2=Edit, 3=Delete)</b><br>
        Selection: <input type="number" name="menu"><br><br>

        <b>Lab 15: Month Name (1-12)</b><br>
        Month Number: <input type="number" min="1" max="12" name="month"><br><br>

        <b>Lab 16: Traffic Light (red, yellow, green)</b><br>
        Color: <input type="text" name="color"><br><br>

        <input type="submit" value="Check Systems">
    </form>
    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lab 14 Logic
        echo "<b>Lab 14 Action:</b> ";
        switch ($_POST['menu']) {
            case 1: echo "Adding record...<br>"; break;
            case 2: echo "Editing record...<br>"; break;
            case 3: echo "Deleting record...<br>"; break;
            default: echo "Invalid Selection<br>";
        }

        // Lab 15 Logic
        echo "<b>Lab 15 Month:</b> ";
        switch ($_POST['month']) {
            case 1: echo "January<br>"; break;
            case 2: echo "February<br>"; break;
            case 3: echo "March<br>"; break;
            case 4: echo "April<br>"; break;
            case 5: echo "May<br>"; break;
            case 6: echo "June<br>"; break;
            case 7: echo "July<br>"; break;
            case 8: echo "August<br>"; break;
            case 9: echo "September<br>"; break;
            case 10: echo "October<br>"; break;
            case 11: echo "November<br>"; break;
            case 12: echo "December<br>"; break;
            default: echo "Invalid Month<br>";
        }

        // Lab 16 Logic
        echo "<b>Lab 16 Traffic Light:</b> ";
        switch (strtolower(trim($_POST['color']))) {
            case 'red': echo "STOP!<br>"; break;
            case 'yellow': echo "READY...<br>"; break;
            case 'green': echo "GO!<br>"; break;
            default: echo "Invalid Color<br>";
        }
    }
    ?>
</body>
</html>