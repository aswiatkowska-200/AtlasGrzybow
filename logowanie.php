<?php
session_start();
require_once 'db_connect.php';

$blad = "";

if (isset($_POST['zaloguj'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $haslo = $_POST['pass'];

    $wynik = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if ($user = mysqli_fetch_assoc($wynik)) {
        if (password_verify($haslo, $user['pass'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['role'] = (int)$user['role'];

            header("Location: glowna.php");
            exit();
        } else {
            $blad = "Złe hasło!";
        }
    } else {
        $blad = "Nie ma użytkownika o takim e-mailu!";
    }
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Logowanie</title>
    <link rel="shortcut icon" href="./img/grzyb.jpg">
    <link rel="stylesheet" type="text/css" href="landing.css">
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>LOGOWANIE</h1>
    </header>

    <div style="width: 350px; margin: 30px auto; background: #f4f4ee; padding: 20px; border-radius: 10px; color: black;">
        <p style="color: red; font-weight: bold;"><?php echo $blad; ?></p>

        <form method="POST" action="logowanie.php">
            E-mail:<br>
            <input type="email" name="email" required style="width: 100%; margin-bottom: 10px;"><br>
            Hasło:<br>
            <input type="password" name="pass" required style="width: 100%; margin-bottom: 15px;"><br>

            <button type="submit" name="zaloguj" style="width: 100%; padding: 10px; background: #3a3a3a; color: white; border: none; border-radius: 5px;">
                Zaloguj się
            </button>
        </form>
    </div>
</body>
</html>