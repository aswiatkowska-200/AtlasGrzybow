<?php
session_start();
require_once 'db_connect.php';

// zabezpieczenie - tylko admin!
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 1) {
    header("Location: glowna.php");
    exit();
}

$komunikat = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') $komunikat = "Dodano nowego użytkownika.";
    if ($_GET['msg'] === 'edited') $komunikat = "Zaktualizowano dane użytkownika.";
}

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
if (isset($_GET['zmien_role']) && isset($_GET['rola'])) {
    $id_uzytkownika = (int)$_GET['zmien_role'];
    $nowa_rola = (int)$_GET['rola'];
    $dozwolone_role = [0, 1];

    if (!in_array($nowa_rola, $dozwolone_role, true)) {
        $komunikat = "Nieprawidłowa wartość roli!";
    } elseif ($id_uzytkownika == $_SESSION['user_id']) {
        $komunikat = "Nie możesz zmienić roli samemu sobie!";
    } else {
        mysqli_query($conn, "UPDATE users SET role = $nowa_rola WHERE user_id = $id_uzytkownika");
        $komunikat = "Zmieniono uprawnienia użytkownika.";
    }
}

//pobranie wszystkich użytkowników z bazy
$wynik = mysqli_query($conn, "SELECT user_id, first_name, last_name, email, role, created_at FROM users ORDER BY last_name ASC");

//ciekawostki
//zatwierdzanie 
if (isset($_GET['zatwierdz_wpis'])) {
    $id_wpisu = (int)$_GET['zatwierdz_wpis'];
    mysqli_query($conn, "UPDATE ciekawostki SET status = 1 WHERE id = $id_wpisu");
    $komunikat = "Ciekawostka została zatwierdzona.";
}

//usuwanie 
if (isset($_GET['usun_wpis'])) {
    $id_wpisu = (int)$_GET['usun_wpis'];
    mysqli_query($conn, "DELETE FROM ciekawostki WHERE id = $id_wpisu");
    $komunikat = "Ciekawostka została usunięta.";
}

//pobranie 
$wynik_wpisy = mysqli_query($conn, "
    SELECT c.id, c.tytul, c.tresc, c.zrodlo, c.obrazek, c.status, u.first_name, u.last_name 
    FROM ciekawostki c 
    JOIN users u ON c.user_id = u.user_id 
    ORDER BY c.status ASC, c.created_at DESC
");

// kontakt

//usuwanie 
if (isset($_GET['usun_wiadomosc'])) {
    $id_wiadomosci = (int)$_GET['usun_wiadomosc'];
    mysqli_query($conn, "DELETE FROM wiadomosci WHERE id = $id_wiadomosci");
    $komunikat = "Wiadomość została usunięta.";
}

//pobranie 
$wynik_wiadomosci = mysqli_query($conn, "SELECT id, imie, email, temat, wiadomosc, created_at FROM wiadomosci ORDER BY created_at DESC");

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
            display: inline-block;
            margin: 2px;
        }
        .btn-dodaj { background-color: #2e6b2e; margin-bottom: 10px; padding: 8px 14px; }
        .btn-rola { background-color: #3a3a3a; }
        .btn-usun { background-color: #b83232; }

        td a {
            text-decoration: none;
            color: black;
        }

        td a:hover {
            text-decoration: underline;
        }
        
        td a.btn-akcja {
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>PANEL ADMINISTRATORA</h1>
    </header>

    <div class="admin-box">
        <h2>Zarządzanie użytkownikami</h2>
        <a class="btn-akcja btn-dodaj" href="admin_user_add.php">+ Dodaj nowego użytkownika</a>

        <?php if ($komunikat != ""): ?>
            <p style="color: #2e6b2e; font-weight: bold;"><?php echo $komunikat; ?></p>
        <?php endif; ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Nazwisko i Imię</th>
                <th>E-mail</th>
                <th>Rola</th>
                <th>Data rejestracji</th>
                <th>Akcje</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($wynik)): ?>
            <tr>
                <td><?php echo $row['user_id']; ?></td>
                <td><?php echo htmlspecialchars($row['last_name'] . ' ' . $row['first_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                    <?php echo ((int)$row['role'] === 1) ? "<b>Admin</b>" : "Użytkownik"; ?>
                </td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a class="btn-akcja btn-rola" href="admin_user_edit.php?id=<?php echo $row['user_id']; ?>">Edytuj</a>
                    <?php if ($row['user_id'] != $_SESSION['user_id']): ?>
                        <?php if ((int)$row['role'] === 0): ?>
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
        <br>
        <h2>Zarządzanie ciekawostkami</h2>
        <table>
            <tr>
                <th>Autor</th>
                <th>Tytuł</th>
                <th>Treść</th>
                <th>Źródło</th>
                <th>Zdjęcie</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
            <?php while ($wpis = mysqli_fetch_assoc($wynik_wpisy)): ?>
            <tr>
                <td><?php echo htmlspecialchars($wpis['first_name'] . ' ' . $wpis['last_name']); ?></td>
                <td><b><?php echo htmlspecialchars($wpis['tytul']); ?></b></td>
                <td><?php echo nl2br(htmlspecialchars($wpis['tresc'])); ?></td>
                <td>
                    <?php if (!empty($wpis['zrodlo'])): ?>
                        <a href="<?php echo htmlspecialchars($wpis['zrodlo']); ?>" target="_blank">Link</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!empty($wpis['obrazek'])): ?>
                        <a href="<?php echo htmlspecialchars($wpis['obrazek']); ?>" target="_blank">Link</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>

                <td>
                    <?php echo ($wpis['status'] == 1) ? "<b>Opublikowana</b>" : "Oczekuje"; ?>
                </td>
                <td>
                    <?php if ($wpis['status'] == 0): ?>
                        <a class="btn-akcja btn-rola" href="admin.php?zatwierdz_wpis=<?php echo $wpis['id']; ?>">Zatwierdź</a>
                    <?php endif; ?>
                    <a class="btn-akcja btn-usun" href="admin.php?usun_wpis=<?php echo $wpis['id']; ?>" onclick="return confirm('Na pewno usunąć tę ciekawostkę?');">Usuń</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <br>
        <h2>Zarządzanie wiadomościami</h2>
        <table>
            <tr>
                <th>Autor</th>
                <th>E-mail</th>
                <th>Temat</th>
                <th>Treść</th>
                <th>Data</th>
                <th>Akcje</th>
            </tr>

            <?php while ($msg = mysqli_fetch_assoc($wynik_wiadomosci)): ?>
            <tr>
                <td><?php echo htmlspecialchars($msg['imie']); ?></td>
                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                <td><b><?php echo htmlspecialchars($msg['temat']); ?></b></td>
                <td><?php echo nl2br(htmlspecialchars($msg['wiadomosc'])); ?></td>
                <td><?php echo $msg['created_at']; ?></td>
                <td>
                    <a class="btn-akcja btn-usun" href="admin.php?usun_wiadomosc=<?php echo $msg['id']; ?>" onclick="return confirm('Na pewno usunąć tę wiadomość?');">Usuń</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>