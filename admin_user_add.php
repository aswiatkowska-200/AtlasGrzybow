<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 1) {
    header("Location: glowna.php");
    exit();
}

$blad = "";

if (isset($_POST['dodaj'])) {
    $imie = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $nazwisko = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $haslo = $_POST['pass'];
    $rola = (int)$_POST['role'];
    $dozwolone_role = [0, 1];

    if (!in_array($rola, $dozwolone_role, true)) {
        $blad = "Nieprawidłowa rola!";
    } else {
        $sprawdz = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($sprawdz) > 0) {
            $blad = "Taki adres e-mail już istnieje w bazie!";
        } else {
            $hash = password_hash($haslo, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (first_name, last_name, email, pass, role) VALUES ('$imie', '$nazwisko', '$email', '$hash', $rola)";
            if (mysqli_query($conn, $sql)) {
                header("Location: admin.php?msg=added");
                exit();
            } else {
                $blad = "Błąd bazy danych.";
            }
        }
    }
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Dodaj użytkownika - Panel Admina</title>
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>DODAJ UŻYTKOWNIKA</h1>
    </header>

    <div style="width: 380px; margin: 30px auto; background: #f4f4ee; padding: 25px; border-radius: 10px; color: black;">
        <p style="color: red; font-weight: bold;"><?php echo $blad; ?></p>

        <form method="POST" action="admin_user_add.php">
            Imię:<br>
            <input type="text" name="first_name" required style="width: 100%; margin-bottom: 10px;"><br>
            Nazwisko:<br>
            <input type="text" name="last_name" required style="width: 100%; margin-bottom: 10px;"><br>
            E-mail:<br>
            <input type="email" name="email" required style="width: 100%; margin-bottom: 10px;"><br>
            Hasło tymczasowe:<br>
            <input type="password" name="pass" required style="width: 100%; margin-bottom: 10px;"><br>
            Rola:<br>
            <select name="role" style="width: 100%; margin-bottom: 15px; padding: 5px;">
                <option value="0">Użytkownik (0)</option>
                <option value="1">Admin (1)</option>
            </select><br>

            <button type="submit" name="dodaj" style="padding: 10px 15px; background: #2e6b2e; color: white; border: none; border-radius: 5px;">Zapisz</button>
            <a href="admin.php" style="margin-left: 10px; color: #3a3a3a;">Anuluj</a>
        </form>
    </div>
</body>
</html>