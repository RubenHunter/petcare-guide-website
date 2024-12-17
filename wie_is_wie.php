<?php
include "connect.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Wie is wie</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="styles/main.css" rel="stylesheet" type="text/css" media="all">
    <link href="styles/layout.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
</head>
<body id="top">
    <!-- Top Background Image Wrapper -->
    <div class="overlay">
        <!-- ################################################################################################ -->
        <?php
        include "navbar.php";
        ?>

        <div class="page-title foodBanner">
            <div class="container text-center">
                <p>Wie Is Wie</p>
            </div>
        </div>
        <div class="scroll-arrow">
            <a href="#target-section">
                <span>&#x2193;</span> Click to Scroll
            </a>
        </div>
    </div>

    <!--Content pagina hier-->
    <div class="container" id="target-section">
        <h1 style="text-align: center; font-size: 3em; margin-bottom: 2em; color: black; font-family: var(--font-title);">
            Team CareGivers
        </h1>

        <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 2rem; margin-top: 2rem;">
            <!-- Team Member 1 -->
            <div style="text-align: center; max-width: 250px;">
                <img src="images/Ashley.jpg" alt="Team Member 1" style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
                <h2 style="font-size: 2em; font-weight: 600; color: var(--primary1); font-family: var(--font-header);">
                    Ashley Vaneynde
                </h2>
                <p style="font-size: 1.5em; color: darkgray; font-family: var(--font-header);">Projectmanager</p>
                <p style="font-size: 1.5em; color: gray; font-family: var(--font-header);">Favoriete dier: Vos</p>
            </div>
            <!-- Team Member 2 -->
            <div style="text-align: center; max-width: 250px;">
                <img src="images/cringepfp.jpg" alt="Team Member 2" style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
                <h2 style="font-size: 2em; font-weight: 600; color: var(--primary1); font-family: var(--font-header);">
                    Ruben Moons
                </h2>
                <p style="font-size: 1.5em; color: darkgray; font-family: var(--font-header);">Hoofdontwikkelaar</p>
                <p style="font-size: 1.5em; color: gray; font-family: var(--font-header);">Favoriete dier: Kinkajoe</p>
            </div>
            <!-- Team Member 3 -->
            <div style="text-align: center; max-width: 250px;">
                <img src="images/matti.png" alt="Team Member 3" style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
                <h2 style="font-size: 2em; font-weight: 600; color: var(--primary1); font-family: var(--font-header);">
                    Matti Lehtinen
                </h2>
                <p style="font-size: 1.5em; color: darkgray; font-family: var(--font-header);">Hoofdontwerper</p>
                <p style="font-size: 1.5em; color: gray; font-family: var(--font-header);">Favoriete dier: Quokka</p>
            </div>
        </div>


        <div class="rowWiecontainer">
            <div class="rowWie">
                <img src="images/vos.jpg" alt="vos">
                <p>Hallo ik ben <b>Ashley</b> ik ben de SPOC dat betekent dat ik verantwoordelijk ben voor het team te managen. Om te zorgen zodat iedereen weet wat te doen en dat ze werk hebben. En dat dit werk ook op tijd wordt ingeleverd. Mijn favoriete dier is een vos, want ik hou van het bos en ze zijn schattig. Ik kom van Antwerpen en ben hier heel mijn leven gebleven. Ik studeer nu aan Karel De Grote Hogeschool en ik wil later software engineer worden</p>
            </div>
            <div class="rowWie">
                <p>Hallo ik ben <b>Ruben</b> ik ben de hoofdontwerper dat betekent dat ik verantwoordelijk ben voor het technische gedeelte van de website en als er problemen zijn kan je bij mij terecht. Ik kom van Perk en ben daar ook opgegroeid. Ik ging voor school naar Mechelen, maar zit nu aan Karel De Grote Hogeschool te Antwerpen.</p>
                <img src="images/Kinkajoe.jpg" alt="Kinkajoe">
            </div>
            <div class="rowWie">
                <img src="images/Quokka1.jpg" alt="Quokka">
                <p>Hallo ik ben <b>Matti</b> en ik ben de hoofdontwerper van de website. Dat betekent dat ik alle pagina's heb ontworpen namens design. Als er ideeën opkomen voor veranderingen kom je bij mij terecht. Ik kom van Mortsel en ga ook naar school aan Karel De Grote in Antwerpen.</p>
            </div>
        </div>

    </div>



    <div class="wrapper row4">
        <?php
        include "footer.php";
        ?>
    </div>
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->

    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <a id="backtotop" href="#top"><i class="fa fa-chevron-up"></i></a>
    <!-- JAVASCRIPTS -->
    <script src="scripts/jquery.min.js"></script>
    <script src="scripts/jquery.backtotop.js"></script>
    <script src="scripts/jquery.mobilemenu.js"></script>
    <script src='https://netdna.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js'></script>
</body>
</html>
