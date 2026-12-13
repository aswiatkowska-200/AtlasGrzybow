<?php session_start(); ?>

<html>
<head>
    <title>Kontakt</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="kontaktstyle.css">
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">

</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>KONTAKT</h1>
    </header>
    
    <section>
    <div id="box">
        <h2>Nasza Siedziba</h2>
        <div class="mapa">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d591.1271142713251!2d19.905344213210764!3d50.06886707769822!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47165bbbc68f979b%3A0xa1229355b5595d3a!2sMiasteczko%20Studenckie%20AGH!5e0!3m2!1spl!2spl!4v1768843929026!5m2!1spl!2spl" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        
        <div class="dane">
            <p><b>Adres:</b> Józefa Rostafińskiego 7a, 30-072 Kraków</p>
            <p><b>E-mail:</b> grzybaza@gmail.com </p>
            <p><b>Telefon:</b> +48 12 858 95 91</p>
        </div>
    </div>
    </section>

    <section>
    <div id="box">
        <h2>Oferty Pracy</h2>
        
        <div class="dane">
           <p class="oferty"><b>Aktualnie nie posiadamy żadnych ofert pracy - zajrzyj tutaj innym razem! :)</b></p>
        </div>
    </div>
    </section>

    <section>
    <div id="box">
        <h2>Współpraca</h2>
               
        <div class="dane">
            <p>
                Zastanawiasz się nad współpracą?
                <br>Masz jakiś ciekawy pomysł?
                <br>A może uważasz, że jesteś w stanie wynieść poziom Grzybazy na zupełnie nowy poziom?
            </p>
            <p class="wspolpraca">
                <b>ODEZWIJ SIĘ!</b>
            </p>
            <p><b>E-mail:</b> grzybaza.wspolpraca@gmail.com </p>
            <p><b>Telefon:</b> +48 12 858 95 92</p>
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



