<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 1) {
    header("Location: glowna.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$wynik = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $id");
$user = mysqli_fetch_assoc($wynik);

$blad = "";

if ($user && isset($_POST['zapisz'])) {
    $imie = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $nazwisko = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $nowe_haslo = $_POST['pass'];
    $rola = (int)$_POST['role'];
    $dozwolone_role = [0, 1];

    if (!in_array($rola, $dozwolone_role, true)) {
        $blad = "Nieprawidłowa wartość roli!";
    } else {
        if (trim($nowe_haslo) !== "") {
            $hash = password_hash($nowe_haslo, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET first_name='$imie', last_name='$nazwisko', email='$email', pass='$hash', role=$rola WHERE user_id=$id";
        } else {
            $sql = "UPDATE users SET first_name='$imie', last_name='$nazwisko', email='$email', role=$rola WHERE user_id=$id";
        }

        if (mysqli_query($conn, $sql)) {
            header("Location: admin.php?msg=edited");
            exit();
        } else {
            $blad = "Błąd zapisu (być może taki e-mail już istnieje).";
        }
    }
}
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Edycja użytkownika - Panel Admina</title>
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>EDYCJA UŻYTKOWNIKA</h1>
    </header>

    <div style="width: 380px; margin: 30px auto; background: #f4f4ee; padding: 25px; border-radius: 10px; color: black;">
        <?php if (!$user): ?>
            <p style="color: red; font-weight: bold;">Nie znaleziono użytkownika.</p>
            <a href="admin.php">Powrót do panelu</a>
        <?php else: ?>
            <p style="color: red; font-weight: bold;"><?php echo $blad; ?></p>

            <form method="POST" action="admin_user_edit.php?id=<?php echo $id; ?>">
                Imię:<br>
                <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required style="width: 100%; margin-bottom: 10px;"><br>
                Nazwisko:<br>
                <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required style="width: 100%; margin-bottom: 10px;"><br>
                E-mail:<br>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required style="width: 100%; margin-bottom: 10px;"><br>
                Nowe hasło (zostaw puste, aby nie zmieniać):<br>
                <input type="password" name="pass" style="width: 100%; margin-bottom: 10px;"><br>
                Rola:<br>
                <select name="role" style="width: 100%; margin-bottom: 15px; padding: 5px;">
                    <option value="0" <?php if ((int)$user['role'] === 0) echo 'selected'; ?>>Użytkownik (0)</option>
                    <option value="1" <?php if ((int)$user['role'] === 1) echo 'selected'; ?>>Admin (1)</option>
                </select><br>

                <button type="submit" name="zapisz" style="padding: 10px 15px; background: #3a3a3a; color: white; border: none; border-radius: 5px;">Zapisz zmiany</button>
                <a href="admin.php" style="margin-left: 10px; color: #3a3a3a;">Anuluj</a>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>