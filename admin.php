<?php
session_start();
require_once 'db_connect.php';

// zabezpieczenie - tylko admin!
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: glowna.php");
    exit();
}

$komunikat = "";

//usuwanie użytkownika
if (isset($_GET['usun'])) {
    $id_do_usuniecia = (int)$_GET['usun'];
    
    if ($id_do_usuniecia == $_SESSION['user_id']) {
        $komunikat = "Nie możesz usunąć własnego konta!";
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE user_id = $id_do_usuniecia");
        $komunikat = "Użytkownik został usunięty.";
    }
}

//zmiana roli 
if (isset($_GET['zmien_role'])) {
    $id_uzytkownika = (int)$_GET['zmien_role'];
    $nowa_rola = (int)$_GET['rola'];

    if ($id_uzytkownika == $_SESSION['user_id']) {
        $komunikat = "Nie możesz zmienić roli samemu sobie!";
    } else {
        mysqli_query($conn, "UPDATE users SET role = $nowa_rola WHERE user_id = $id_uzytkownika");
        $komunikat = "Zmieniono uprawnienia użytkownika.";
    }
}

//pobranie wszystkich użytkowników z bazy
$wynik = mysqli_query($conn, "SELECT user_id, first_name, last_name, email, role, created_at FROM users");
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Panel Administratora - Atlas Grzybów</title>
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
    <style>
        .admin-box {
            width: 85%;
            max-width: 950px;
            margin: 30px auto;
            background: #f4f4ee;
            padding: 25px;
            border-radius: 12px;
            color: #2f2a24;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }
        th, td {
            border: 1px solid #a3b19c;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #6b7b63;
            color: white;
        }
        .btn-akcja {
            padding: 5px 10px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-rola { background-color: #3a3a3a; }
        .btn-usun { background-color: #b83232; }
    </style>
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>PANEL ADMINISTRATORA</h1>
    </header>

    <div class="admin-box">
        <h2>Zarządzanie użytkownikami</h2>

        <?php if ($komunikat != ""): ?>
            <p style="color: #2e6b2e; font-weight: bold;"><?php echo $komunikat; ?></p>
        <?php endif; ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Imię</th>
                <th>Nazwisko</th>
                <th>E-mail</th>
                <th>Rola</th>
                <th>Data rejestracji</th>
                <th>Akcje</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($wynik)): ?>
            <tr>
                <td><?php echo $row['user_id']; ?></td>
                <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                    <?php echo ($row['role'] == 1) ? "<b>Admin</b>" : "Użytkownik"; ?>
                </td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <?php if ($row['user_id'] != $_SESSION['user_id']): ?>
                        <?php if ($row['role'] == 0): ?>
                            <a class="btn-akcja btn-rola" href="admin.php?zmien_role=<?php echo $row['user_id']; ?>&rola=1">Nadaj Admina</a>
                        <?php else: ?>
                            <a class="btn-akcja btn-rola" href="admin.php?zmien_role=<?php echo $row['user_id']; ?>&rola=0">Odbierz Admina</a>
                        <?php endif; ?>

                        <a class="btn-akcja btn-usun" href="admin.php?usun=<?php echo $row['user_id']; ?>" onclick="return confirm('Na pewno usunąć tego użytkownika?');">Usuń</a>
                    <?php else: ?>
                        <i>(Twoje konto)</i>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>