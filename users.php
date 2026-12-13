<?php
session_start();
require_once 'db_connect.php';

//!!!! ochrona podstrony: tylko dla zalogowanych
if (!isset($_SESSION['user_id'])) {
    header("Location: logowanie.php");
    exit();
}

$sql = "SELECT first_name, last_name, DATE_FORMAT(created_at, '%e %M %Y') AS data_rejestracji 
        FROM users 
        ORDER BY created_at ASC";
$wynik = mysqli_query($conn, $sql);
$liczba_osob = mysqli_num_rows($wynik);
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Użytkownicy - Atlas Grzybów</title>
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
    <style>
        .users-box {
            width: 80%; max-width: 700px; margin: 30px auto;
            background: #f4f4ee; padding: 25px; border-radius: 12px; color: #2f2a24;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        th, td { border: 1px solid #a3b19c; padding: 10px; text-align: left; }
        th { background-color: #6b7b63; color: white; }
    </style>
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>UŻYTKOWNICY</h1>
    </header>

    <div class="users-box">
        <h2>Lista użytkowników</h2>
        <p>Obecnie zarejestrowanych jest <b><?php echo $liczba_osob; ?></b> osób.</p>

        <table>
            <tr>
                <th>Nazwisko, Imię</th>
                <th>Data rejestracji</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($wynik)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['last_name'] . ", " . $row['first_name']); ?></td>
                <td><?php echo $row['data_rejestracji']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>