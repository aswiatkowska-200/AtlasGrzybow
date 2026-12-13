<?php
session_start();
require_once 'db_connect.php';

$komunikat = "";

// dodanie ciekawostki
if (isset($_POST['dodaj_ciekawostke']) && isset($_SESSION['user_id'])) {
    $user_id = (int)$_SESSION['user_id'];
    $tytul = mysqli_real_escape_string($conn, trim($_POST['tytul']));
    $tresc = mysqli_real_escape_string($conn, trim($_POST['tresc']));
    $zrodlo = mysqli_real_escape_string($conn, trim($_POST['zrodlo']));
    $sciezka_obrazka = "";

    if (!empty($_FILES['obrazek']['name'])) {
        $sciezka_obrazka = "./img/" . time() . "_" . basename($_FILES['obrazek']['name']);
        move_uploaded_file($_FILES['obrazek']['tmp_name'], $sciezka_obrazka);
    }

    if ($tytul != "" && $tresc != "") {
        $sql = "INSERT INTO ciekawostki (user_id, tytul, tresc, zrodlo, obrazek, status) 
                VALUES ($user_id, '$tytul', '$tresc', '$zrodlo', '$sciezka_obrazka', 0)";
        if (mysqli_query($conn, $sql)) {
            $komunikat = "Dziękujemy! Twoja ciekawostka została wysłana i czeka na zatwierdzenie przez administratora.";
        } else {
            $komunikat = "Wystąpił błąd podczas zapisywania wpisu.";
        }
    } else {
        $komunikat = "Wypełnij zarówno tytuł, jak i treść ciekawostki!";
    }
}

// pobranie zatwierdzonych
$wynik_ciekawostki = mysqli_query($conn, "
    SELECT c.tytul, c.tresc, c.zrodlo, c.obrazek, c.created_at, u.first_name 
    FROM ciekawostki c 
    JOIN users u ON c.user_id = u.user_id 
    WHERE c.status = 1 
    ORDER BY c.created_at DESC
");
?>
<html>
<head>
    <title>Ciekawostki</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="ciekawostkistyle.css?v=3">
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>CIEKAWOSTKI</h1>
    </header>

        <div id="box">
            <div class="wstep">
                <h2>NA WSTĘPIE</h2>
                <p>Tutaj poznacie najciekawsze fakty o grzybach.</p>
                <p>Serdecznie zachęcamy was do dzielenia się własnymi ciekawostkami w sekcji OD WAS.</p>
                <p>Czekamy na wasze wpisy!</p>
            </div>

            <div class="spis">
                <h2 id="spis">SPIS TREŚCI</h2>
                <ul>
                    <li>
                        <a href="#tab">OD WAS</a>
                    </li>
                    <li>
                        <a href="#c1">CIEKAWOSTKA #1</a>
                    </li>
                    <li>
                        <a href="#c2">CIEKAWOSTKA #2</a>
                    </li>
                </ul>
            </div>

        </div>

        <section>
            <fieldset id="tab"> 
                
                <h2>PONIŻEJ MIEJSCE NA TWÓJ WPIS</h2>

                <?php if ($komunikat != ""): ?>
                    <p class="komunikat-ciekawostka"><?php echo htmlspecialchars($komunikat); ?></p>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="ciekawostki.php" enctype="multipart/form-data">
                        <p>
                            <input type="text" name="tytul" class="form-pole" placeholder="Tytuł Twojego wpisu" required>
                            <br>
                            <textarea id="wpisano" name="tresc" rows="8" cols="30" placeholder="Napisz własny wpis... " required></textarea>
                            <br>
                            <input type="url" name="zrodlo" class="form-pole" placeholder="Link do źródła (opcjonalnie)">
                            <br>
                            Dodaj zdjęcie (opcjonalnie) <input type="file" name="obrazek" accept="image/*">
                            <br><br>
                            <input type="submit" name="dodaj_ciekawostke" id="button" value="Dodaj">
                        </p>
                    </form>
                <?php else: ?>
                    <p class="info-logowanie">
                        <a href="logowanie.php">Zaloguj się</a>, aby dodać własną ciekawostkę!
                    </p>
                <?php endif; ?>

                <div class="zrodlo">
                <br><br>
                <a href="#spis" class="powrot">WRÓĆ DO SPISU</a>
                </div>

                <ul id="dodane">
                    <?php while ($wpis = mysqli_fetch_assoc($wynik_ciekawostki)): ?>
                        <li>
                            <b>WPIS OD: <?php echo htmlspecialchars($wpis['first_name']); ?></b>
                            <small>(<?php echo $wpis['created_at']; ?>)</small><br><br>
                            
                            <span class="wpis-tytul"><?php echo htmlspecialchars($wpis['tytul']); ?></span><br><br>
                            
                            <span class="wpis-tresc"><?php echo nl2br(htmlspecialchars($wpis['tresc'])); ?></span>

                            <?php if (!empty($wpis['obrazek'])): ?>
                                <br><br>
                                <img src="<?php echo htmlspecialchars($wpis['obrazek']); ?>" class="wpis-obrazek">
                            <?php endif; ?>

                            <?php if (!empty($wpis['zrodlo'])): ?>
                                <div class="zrodlo">
                                    <br>
                                    <a href="<?php echo htmlspecialchars($wpis['zrodlo']); ?>" target="_blank">Źródło: click</a>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>

                    <li>
                        <b>WPIS OD FANA:</b><br><br>
                        Przepis na zupę grzybową:<br><br>
                        <div class="zrodlo">
                            <a href="https://youtu.be/hzf6fSq2T7g?si=rp6QKjIWxwG_OigS">https://youtu.be/hzf6fSq2T7g?si=rp6QKjIWxwG_OigS</a> 
                            </div><br>
                        <div class="film">
                            <iframe width="560" height="315" src="https://www.youtube.com/embed/hzf6fSq2T7g?si=U1v3TK7ae09vKGcs" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                        </div>
                    </li>
                    
                    <li>
                        <b>WPIS OD FANA:</b><br><br>
                        Moje zdjęcie z grzybobrania:<br><br>
                        <img src="./img/magda.jpg">
                    </li>

                </ul>

            </fieldset>

            <div id="c1">
                <b><h2>CIEKAWOSTKA 1</h2></b>
                <div class="tresc">
                    <p>
                    <strong>GRZYBY "ELIKSIRY"</strong><br><br>
                    <b>REISHI – Eliksir Nieśmiertelności</b>
                    <br>Nazywany w Chinach <b>grzybem nieśmiertelności</b>.
                    <br>Odmładza organizm, zbija wysokie ciśnienie i cholesterol oraz ma właściwości przeciwbakteryjne, antywirusowe oraz wykazuje działanie przeciwnowotworowe;
        
                    </p>
                    <img src="./img/reishi.jpg">
                    <p>
                    <b>SHIITAKE – Eliksir Odporności</b> 
                    <br>Te grzyby zawierają w sobie witaminę D oraz witaminy z grupy B, co pozytywnie wpływa na pracę układu nerwowego. 
                    <br>Dodatkowo znajdziemy w nich <b>lentinan</b>, substancję, która stymuluje odporność, a także pomaga w terapii nowotworowej. 
                    <br>Shiitake regulują poziom cukru we krwi, a także pomagają w normalizacji poziomu cholesterolu. 
                    <br>Wpływają też pozytywnie na pracę układu pokarmowego dzięki dużej zawartości błonnika pokarmowego;
                    </p>
                    <img src="./img/shiitake.jpg">
                    <p>
                    <b>MAITAKE – Eliksir Odchudzający</b> 
                    <br>Pomaga w stabilizacji poziomu cukru i wspiera w walce z nadciśnieniem. Uważa się, że ten grzyb redukuje odkładanie się tkanki tłuszczowej w organizmie.
                    </p>
                    <img src="./img/mitake.jpg">
                </div>
                <div class="zrodlo">
                    <br><br>
                    <a href="https://apteline.pl/artykuly/grzyby-jako-skladniki-lecznicze-wlasciwosci-medyczne-grzybow-mykoterapia?srsltid=AfmBOopRvv7fE_BVXzv2N7vdIWl8MqDIVdZh-xpnvg5M4XGgdFvZD905#Grzyby+witalne+rodzaje">Źródło: click</a> <br><br>
                    <a href="#spis" class="powrot">WRÓĆ DO SPISU</a>
                </div>
            </div>

            <div id="c2" class="ciekawostka">
                <b><h2>CIEKAWOSTKA 2</h2></b>
                <div class="tresc">
                    <p>
                    <strong>ŚWIECĄCE GRZYBY</strong><br><br>
                    W Polsce można spotkać grzyby, które emitują światło! Przykładem jest Omphalotus olearius, którego owocniki mogą świecić w ciemności dzięki zjawisku bioluminescencji. 
                    <br><br>
                    <b>Spróbuj najechać na zdjęcie >>>>>>>>>>>>>>></b>
                    </p>
                    <img src="./img/swiecacy.jpg" class="swiecacy">
                </div>
                <div class="zrodlo">
                    <br><br>
                    <a href="https://www.twinkl.pl/blog/polskie-grzyby">Źródło: click</a><br><br>
                    <a href="#spis" class="powrot">WRÓĆ DO SPISU</a>
                </div>
            </div>
        </section>

    <footer class="stopka">
        <div class="copyright">
            <b>Copyright &copy 2026 GrzyBaza</b>
        </div>
  
        <div class="ikony">
            <a href="#"><img src="./img/ig.png" alt="Instagram"></a>
            <a href="#"><img src="./img/fb.png" alt="Facebook"></a>
            <a href="#"><img src="./img/x.avif" alt="X"></a>
            <a href="#"><img src="./img/pinterest.png" alt="Pinterest"></a>
        </div>
    </footer>
</body>
</html>