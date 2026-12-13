<?php session_start(); ?>

<!DOCTYPE>
<html>
    <head>
        <title>Informacje</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="informacjestyle.css">
        <link rel="stylesheet" type="text/css" href="landing.css">
        <link rel="shortcut icon" href="./img/grzyb.jpg">
    </head>
    <body>
        <header>
            <?php include('nav.php'); ?>
            <h1>INFORMACJE</h1>
        </header>
        <div id="spis">
            <h2>SPIS TREŚCI</h2>
            <ul>
                <li>
                    <a href="#jeden">1. Rodzaj lasu a grzyby</a>
                </li>
                <li>
                    <a href="#dwa">2. Dzikie zwierzęta</a>
                </li>
                <li>
                    <a href="#trzy">3. Jak poprawnie zbierać grzyby?</a>
                </li>
                <li>
                    <a href="#cztery">4. Zgubiłeś się - co teraz?</a>
                </li>
            </ul>
        </div>

        <div id="box">
            <div id="jeden">
                <h2>1. Rodzaj lasu a grzyby</h2>
                <p>
                    Występowanie konkretnych gatunków grzybów jest ściśle powiązane z rodzajem drzewostanu. 
                    Warto wiedzieć, że wiele grzybów żyje w tzw. <b>mikoryzie</b> z konkretnymi gatunkami drzew. To fascynująca współpraca, w której grzyby dostarczają drzewom wodę i sole mineralne, a w zamian otrzymują niezbędne cukry.
                    To właśnie dlatego doświadczeni grzybiarze patrzą najpierw na korony drzew, a dopiero potem pod nogi. 
                    <br><b>Najlepszym czasem na zbiory</b> są zazwyczaj dni po ciepłych, deszczowych nocach, kiedy to wilgotność gleby i temperatura stymulują szybki wzrost owocników.
                    <br><br>W <b>lasach iglastych</b>, pod sosnami i świerkami, najczęściej spotkamy borowiki szlachetne oraz maślaki. 
                    <br>Z kolei <b>lasy liściaste</b>, zwłaszcza bukowe i dębowe, to idealne miejsce na poszukiwania koźlarzy oraz kurek, które lubią wilgotne, zacienione poszycie.
                </p>
                <div id="zdjecie">
                    <img src="./img/lasy.jpg" alt="Las">
                </div>
                <div id="powrot">
                    <a href="#spis">WRÓĆ DO SPISU</a>
                </div>
            </div>

            <hr>

            <div id="dwa">
                <h2>2. Dzikie zwierzęta</h2>
                <p>
                    Polskie lasy są domem dla wielu fascynujących gatunków zwierząt, które odgrywają kluczową rolę w ekosystemie. Największymi ssakami, jakie możemy spotkać na szlaku, są <b>jelenie szlachetne</b> oraz <b>sarny</b>, a przy odrobinie szczęścia – dostojne <b>łosie</b>. 
                    W gęstwinach ukrywają się również mniejsi mieszkańcy, tacy jak <b>lisy</b>, <b>borsuki</b> czy liczne gatunki <b>ptaków śpiewających</b>.
                    <br><br><b>Pamiętajmy, że w lesie jesteśmy tylko gośćmi!!!</b> Aby nie zakłócać spokoju dzikich mieszkańców, należy zachowywać ciszę – głośne rozmowy czy muzyka mogą wywołać u zwierząt ogromny stres i zmusić je do ucieczki, co jest szczególnie niebezpieczne w okresie zimowym lub rozrodczym. 
                    <b>W przypadku bezpośredniego spotkania ze zwierzęciem</b>, najlepiej zatrzymać się, nie wykonywać gwałtownych ruchów i pozwolić mu spokojnie odejść. <b>NIGDY nie próbujmy podchodzić bliżej</b>, by zrobić zdjęcie, ani – pod żadnym pozorem – <b>nie dokarmiajmy dzikich zwierząt</b>, gdyż może to zaburzyć ich naturalne instynkty przetrwania.
                </p>
                <div id="zdjecie">
                    <img src="./img/wilki.jpg" alt="Las">
                </div>
                <div id="powrot">
                    <a href="#spis">WRÓĆ DO SPISU</a>
                </div>
            </div>

            <hr>

            <div id="trzy">
                <h2>3. Jak poprawnie zbierać grzyby?</h2>
                <p>
                    Prawidłowy sposób zbioru chroni grzybnię i pozwala lasowi odrodzić się w kolejnym sezonie. Właściwa technika zbioru grzybów jest kluczowa nie tylko dla zachowania ich walorów smakowych, ale przede wszystkim dla ochrony leśnego ekosystemu. 
                    <br><br><b>Oto najważniejsze zasady:</b><br>
                    <br><b>Wykręcanie lub wycinanie:</b> Grzyby o pełnym trzonie (np. borowiki) można <u>delikatnie wykręcać</u>, natomiast gatunki blaszkowate lepiej <u>wycinać ostrym nożem tuż nad ziemią</u>. Obie metody są poprawne, o ile nie uszkadzasz ściółki.
                    <br><b>Zasłoń miejsce zbioru:</b> Po wyjęciu grzyba <u>koniecznie przykryj dołek mchem lub ziemią!</u> Dzięki temu grzybnia nie wyschnie i będzie mogła dalej owocować.<br>
                    <b>Tylko koszyk:</b> <u>Nigdy nie używaj reklamówek!</u> W plastiku grzyby szybko się psują i mogą stać się toksyczne. Przewiewny kosz to podstawa!<br>
                    <b>Pewność to podstawa:</b> <u>Zbieraj tylko te okazy, które znasz!</u> Jeśli masz jakiekolwiek wątpliwości – lepiej zostaw grzyba w lesie.                
                </p>
                <div id="zdjecie">
                    <img src="./img/grzybki.jpg" alt="Las">
                </div>
                <div id="powrot">
                    <a href="#spis">WRÓĆ DO SPISU</a>
                </div>
            </div>

            <hr>


            <div id="cztery">
                <h2>4. Zgubiłeś się - co teraz?</h2>
                <p>
                    Gdy zorientujesz się, że straciłeś orientację w terenie, najważniejszym krokiem jest natychmiastowe <b>zatrzymanie się</b> i <b>opanowanie narastającego stresu</b>. 
                    Zamiast chaotycznie brnąć głębiej w gęstwinę, pozostań w miejscu, co znacznie ułatwi pracę ratownikom i zwiększy Twoje szanse na szybkie odnalezienie. 
                    Staraj się regularnie <b>nasłuchiwać dźwięków</b> otoczenia i <b>wołać o pomoc</b>, a jeśli masz taką możliwość, <b>udaj się w stronę najbliższego punktu charakterystycznego</b>, takiego jak słupek oddziałowy lub szeroka droga leśna. 
                    Pamiętaj również, aby <b>oszczędzać energię</b> oraz <b>zadbać o swoją widoczność</b>, zwłaszcza jeśli posiadasz na sobie elementy odblaskowe lub jaskrawą odzież, która wyróżnia się na tle leśnej roślinności.                
                </p>
                <div id="zdjecie">
                    <img src="./img/zguba.png" alt="Las">
                </div>
                <div id="powrot">
                    <a href="#spis">WRÓĆ DO SPISU</a>
                </div>
            </div>
        </div>
    </body>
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
</html>