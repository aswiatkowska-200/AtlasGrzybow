<?php session_start(); ?>

<html>
<head>
    <title>Atlas Grzybów</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="atlasstyle.css">
    <link rel="stylesheet" type="text/css" href="landing.css">
    <link rel="shortcut icon" href="./img/grzyb.jpg">
</head>
<body>
    <header>
        <?php include('nav.php'); ?>
        <h1>ZBIERZ GRZYBY</h1>
    </header>
    <div id="album">
        <div id="p1" class="photo">
            <img src="./img/borowik.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Borowik szlachetny </h2>
                <p><b style="color: green;">JADALNY</b></p>
                <p>Często mylony z innymi, niejadalnymi gatunkami borowików</p>
                <p>Rozpoznasz go po jasnej, wypukłej siateczce na nodze grzyba.
                    <br> Jego miąższ po zgnieceniu nie zmienia koloru.</p>

            </div>
        </div>
        <div id="p2" class="photo">
            <img src="./img/koźlarz.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Koźlarz babka </h2>
                <p><b style="color: green;">JADALNY</b></p>
                <p>Ma charakterystyczną, chropowatą nogę pokrytą ciemnymi łuseczkami.<br> Idealny do suszenia.</p>

            </div>
        </div>
        <div id="p3" class="photo">
            <img src="./img/kania.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Czubajka kania </h2>
                <p><b style="color: green;">JADALNY</b></p>
                <p>Można ją pomylić z groźnym <b>Muchomorem sromotnikowym</b>.</p>
                <p>Kapelusz kani jest większy od muchomora
                    oraz jest pokryty brązowymi łuskami, co ułatwia identyfikację</p>
            </div>

        </div>
        <div id="p4" class="photo">
            <img src="./img/muchomor.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Muchomor sromotnikowy </h2>
                <p><b style="color:darkred;">TRUJĄCY!</b></p>
                <p>Niestety bardzo podobny do <b>Czubajki kani</b> lub gołąbków.</p>
                <p>W przeciwieństwie do kani, jego pierścień jest przytwierdzony na stałe. 
                   <br> U podstawy nogi ma wyraźną osłonkę przypominającą kielich.</p>

            </div>
        </div>

        <!-- borowik ceglastopory -->
        <div id="p5.1" class="photo">
            <img src="./img/ceglastopory.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
               <h2>Borowik ceglastopory </h2>
               <p><b style="color: green;">JADALNY </b></p>
                <p>Mylony z <b>Borowikiem szatańskim</b> przez czerwone zabarwienie nogi.</p>
                <p>Ma ciemnobrązowy, matowy kapelusz. 
                <br>W wyniku zgniecenia zmeinia kolor na błękitny.</p>
            </div>
            
        </div>

        <div id="p5.2" class="photo">
            <img src="./img/szatański.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
               <h2>Borowik szatański </h2>
               <p><b style="color: darkred;">TRUJĄCY!</b></p>
            <p>Mylony z <b>Borowikiem ceglastoporym</b> przez czerwonawy spód kapelusza.</p>
            <p>Kapelusz szatana jest niemal biały lub szary, co odróżnia go od jadalnych borowików o ciemnych barwach.</p>
            </div>    
            
        </div>

        <div id="p6" class="photo">
            <img src="./img/krowiak.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Krowiak powinięty </h2>
                <p><b style="color: darkred;">TRUJĄCY</b></p>
                <p>Bardzo długo był uznawany za jadalny, co okazało się nieprawdą. </p>
                <p>Charakteryzuje się podwiniętymi brzegami kapelusza o wklęsłym kształcie.
                <br>Jego barwa ma zwykle żółtobrązowy lub oliwkowy odcień. </p>
            </div>
        </div>
        <!-- mleczaj rydz -->
         <div id="p7" class="photo">
            <img src="./img/mleczaj.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Mleczaj rydz </h2>
                <p><b style="color: green;">JADALNY</b></p>
                <p>Podobny do Mleczaja wełnianki, który jest trujący.</p>
                <p>Zawiera sok o barwie marchewkowej. 
                <br>Po uszkodzeniu zielenieje</p>
            </div>
        </div>
        <!-- jakis muchomor -->
          <div id="p8" class="photo">
            <img src="./img/czerwony.jpg">
            <button class="toggle-button">Zbierz</button>

            <div class="tekst">
                <h2>Muchomor czerwony </h2>
                <p><b style="color: darkred;">TRUJĄCY!</b></p>
                <p>Łatwy do zidentyfikowania ze względu na charakterystyczny czerwony kapelusz z białymi kropkami.</p>

            </div>
        </div>
    

    </div>

    <script>       
        const buttons = document.querySelectorAll('.toggle-button'); 
        const teksts = document.querySelectorAll('.tekst'); 

        buttons.forEach((el) => {        
                el.addEventListener('click', (e) => {   
                            const elNext = el.nextElementSibling;
                            const check = elNext.classList.contains('active')        
                            remover();         

                            if( !check ) {
                                elNext.classList.add('active');
                                el.textContent = "Zebrany grzyb:";  
                            }   
                        })           
                    });

                    function remover() {        
                    teksts.forEach((ele) => {          
                        ele.classList.remove('active');     
                    });      

                    buttons.forEach((bt) => {
                        bt.textContent = "Zbierz";
                    });
                }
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


        




