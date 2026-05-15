<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        <b>Lab 8: Voting Eligibility</b><br>
        Age: <input type="number" name="age"><br>
        Citizenship: <input type="text" name="citizen" placeholder="e.g. Filipino"><br><br>

        <b>Lab 9: Discount Calculator</b><br>
        Purchase Amount: <input type="number" name="amount"><br><br>

        <b>Lab 10: Simple Login</b><br>
        Username: <input type="text" name="user"><br>
        Password: <input type="password" name="pwd"><br><br>

        <input type="submit" value="Submit">
    </form>
    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lab 8 Logic (Nested If)
        $age = $_POST['age'];
        $citizen = strtolower($_POST['citizen']);
        echo "<b>Lab 8:</b> ";
        if ($age >= 18) {
            if ($citizen == "filipino") { echo "Eligible to vote.<br>"; } 
            else { echo "Not a citizen. Cannot vote.<br>"; }
        } else { echo "Too young to vote.<br>"; }

        // Lab 9 Logic
        $amount = $_POST['amount'];
        echo "<b>Lab 9:</b> ";
        if ($amount >= 1000) { echo "20% discount applied!<br>"; } 
        elseif ($amount >= 500) { echo "10% discount applied!<br>"; } 
        else { echo "No discount.<br>"; }

        // Lab 10 Logic
        $user = $_POST['user'];
        $pwd = $_POST['pwd'];
        echo "<b>Lab 10:</b> ";
        if ($user == "admin" && $pwd == "1234") { echo "Login Successful!<br>"; } 
        else { echo "Invalid Username or Password.<br>"; }
    }
    ?>
</body>
</html>