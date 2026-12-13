<?php session_start(); ?>

<!DOCTYPE>
<html>
    <head>
        <title>Strona Główna</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="glownastyle.css">
        <link rel="stylesheet" type="text/css" href="landing.css">
        <link rel="shortcut icon" href="./img/grzyb.jpg">
    </head>
    <body>
        <header>
            <?php include('nav.php'); ?>
            <h1>GRZYBAZA</h1>
        </header>
        <div id="box">
            <div class="wiersz">
                <div class="opis">
                    <h2>KIM JESTEŚMY?</h2>
                    <p><b>Grzybaza</b> powstała z inicjatywy miłośników grzybobrania z całej Polski! Zebraliśmy się, aby wspólnie móc dostarczyć wszystkim zainteresowanym niezbędnych informacji, dzięki którym w lesie będziecie czuć się lepiej niż przed własnym telewizorem!!</p>
                </div>
                <div class="zdj">
                    <img src="./img/whoarewe.jpg" alt="Szczęśliwi ludzie na trawie.">
                </div>
            </div>

            <div class="wiersz reverse">
                <div class="opis">
                    <h2>DLACZEGO DZIAŁAMY?</h2>
                    <p>
                        Naszym głównym celem jest zachęcenie jak największej ilości osób do tego przecudownego hobby jakim jest <b>GRZYBOBRANIE!!!</b>
                        <br>Przy tym chcemy, aby na naszej stronie znajdowały się tylko sprawdzone informacje, które pozwolą czytelnikom dowiedzieć się, jak poprawnie należy zachowywać się w lesie, aby nie wystraszyć zarówno zwierząt, jak i grzybów! 
                    </p>
                </div>
                <div class="zdj">
                    <img src="./img/dlaczego.jpg" alt="Radosny grzyb.">
                </div>
            </div>

            <div class="wiersz 3">
                <div class="opis">
                    <h2>CO ZNAJDZIESZ NA NASZEJ STRONIE?</h2>
                    <p>
                        Cztery sekcje:
                        <li>
                            W pierwszej ( <b>Atlas Grzybów</b> ) można znaleźć Quiz, w którym da się zebrać grzyby i sprawdzić się czy trafiło się na muchomora, czy też nie!
                        </li>
                        <li>
                            W <b>Informacjach</b> znajdują się najpotrzebniejsze wiadomości, które powinien wiedzieć każdy początkujący grzybiarz.
                        </li>
                        <li>
                            Sekcja <b>Ciekawostek</b> pozwala na zamieszczenie własnego wpisu ze swojego poprzedniego grzybobrania oraz przeczytanie nieoczywistych niuansów ze świata GRZYBÓW!
                        </li>
                        <li>
                            A w ostatniej zakładce <b>Kontakt</b> znajdziesz między innymi adres naszej siedziby oraz numer telefonu do Przewodniczącego Grzybiarza!
                        </li>
                    </p>
                </div>
                <div class="zdj">
                    <img src="./img/mushroom.jpg" alt="Grzybki na runie.">
                </div>
            </div>
        </div>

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