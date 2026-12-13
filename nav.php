<nav>
    <a href="glowna.php">Strona Główna</a>
    <a href="atlas.php">Atlas Grzybów</a>
    <a href="informacje.php">Informacje</a>
    <a href="ciekawostki.php">Ciekawostki</a>
    <a href="kontakt.php">Kontakt</a>
</nav>

<div class="auth-links">
    <?php if (isset($_SESSION['user_id'])): ?>
        <span>Witaj, <?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
        <a href="users.php">Użytkownicy</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 1): ?>
            <a href="admin.php">Panel Admina</a>
        <?php endif; ?>
        <a href="logout.php">Wyloguj się</a>
    <?php else: ?>
        <a href="logowanie.php">Logowanie</a>
        <a href="rejestracja.php">Rejestracja</a>
    <?php endif; ?>
</div>