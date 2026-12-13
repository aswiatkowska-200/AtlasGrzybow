<?php
session_start();
require_once 'db_connect.php';

$blad = "";
$sukces = "";

if (isset($_POST['rejestruj'])) {
    $imie = mysqli_real_escape_string($conn, $_POST['first_name']);
    $nazwisko = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $haslo1 = $_POST['pass'];
    $haslo2 = $_POST['pass2'];

    if ($haslo1 != $haslo2) {
        $blad = "Hasła nie są takie same!";
    } else {
        $sprawdz = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        if (mysqli_num_rows($sprawdz) > 0) {
            $blad = "Taki e-mail już istnieje w bazie!";
        } else {
            $haslo_hash = password_hash($haslo1, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (first_name, last_name, email, pass, role) 
                    VALUES ('$imie', '$nazwisko', '$email', '$haslo_hash', 0)";
            
            if (mysqli_query($conn, $sql)) {
                $sukces = "Konto utworzone! Możesz się teraz zalogować.";
            } else {
                $blad = "Błąd zapisu do bazy.";
            }
        }
    }
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Rejestracja</title>
    <link rel="shortcut icon" href="./img/grzyb.jpg">
    <link rel="stylesheet" type="text/css" href="landing.css">
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>REJESTRACJA</h1>
    </header>

    <div style="width: 350px; margin: 30px auto; background: #f4f4ee; padding: 20px; border-radius: 10px; color: black;">
        <?php if ($blad != ""): ?>
            <p style="color: #b83232; font-weight: bold;"><?php echo $blad; ?></p>
        <?php endif; ?>

        <?php if ($sukces != ""): ?>
            <p style="color: #2e6b2e; font-weight: bold;"><?php echo $sukces; ?></p>
        <?php endif; ?>

        <form method="POST" action="rejestracja.php">
            Imię:<br>
            <input type="text" name="first_name" required style="width: 100%; margin-bottom: 10px;"><br>
            Nazwisko:<br>
            <input type="text" name="last_name" required style="width: 100%; margin-bottom: 10px;"><br>
            E-mail:<br>
            <input type="email" name="email" required style="width: 100%; margin-bottom: 10px;"><br>
            Hasło:<br>
            <input type="password" name="pass" required style="width: 100%; margin-bottom: 10px;"><br>
            Powtórz hasło:<br>
            <input type="password" name="pass2" required style="width: 100%; margin-bottom: 15px;"><br>

            <button type="submit" name="rejestruj" style="width: 100%; padding: 10px; background: #b83232; color: white; border: none; border-radius: 5px;">
                Zarejestruj się
            </button>
        </form>
    </div>
</body>
</html>