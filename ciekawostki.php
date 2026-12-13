<?php session_start(); ?>

<html>
<head>
    <title>Ciekawostki</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="ciekawostkistyle.css">
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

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

                <form>
                    <p>
                        <textarea id="wpisano" name="message" rows="10" cols="30" placeholder="Napisz własną ciekawostkę"></textarea>
                        <br>
                        <input type="submit" name="button" id="button" value="Dodaj" >
                    </p>
                </form>

                <div class="zrodlo">
                <br><br>
                <a href="#spis" class="powrot">WRÓĆ DO SPISU</a>
                </div>

                <ul id="dodane">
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
                        <img src="./img/magda.jpg" style="min-height: 400px !important; width: auto; max-width: 100% !important; object-fit: contain;">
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


        <script>
           $(document).ready(function() {
            
            $('#button').on('click', function(e) { 
                e.preventDefault();
                let tekst= $('#wpisano').val();
                $('#dodane').prepend( '<li><strong>WPIS OD FANA:</strong><br><br>' + tekst + '</li>');
                $('#wpisano').val("")
            });

        });


        </script>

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



