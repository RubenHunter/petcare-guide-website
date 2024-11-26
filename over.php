<?php
include "connect.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Over</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="styles/main.css" rel="stylesheet" type="text/css" media="all">
    <link href="styles/layout.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">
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
                <p>Over Ons</p>
            </div>
        </div>
    </div>

    <!--Content pagina hier-->
    <div class="about-container">
        <div class="row-about">
            <div class="about-mission">
                <h1 style="text-align: center; font-size: 3em; margin-bottom: 2em; color: black; font-family: var(--font-title);">
                    Onze Missie
                </h1>
                <p style="font-family: var(--font-body);">
                    Als Caregivers hebben wij het op ons genomen om op een eenvoudige manier betrouwbare
                    informatie aan te bieden aan huisdiereigenaren wereldwijd. We vinden dat elk huisdier de
                    best mogelijke zorg verdient. Daarom hebben we zorgvuldig samengestelde careguides ontwikkeld,
                    vol met praktische tips en advies, zodat jouw dier zijn beste leven kan leiden.
                </p>
            </div>
            <div class="why-careguides">
                <h1 style="text-align: center; font-size: 3em; margin-bottom: 2em; color: black; font-family: var(--font-title);">
                    Waarom Careguides?
                </h1>
                <p style="font-family: var(--font-body);">
                    Als huisdiereigenaren zelf, hebben we al vaak gemerkt dat er online vaak verwarrende of zelfs
                    tegenstrijdige informatie te vinden is over huisdierverzorging. Dit kan frustrerend zijn, en
                    soms zelfs schadelijk voor je huisdier. Onze careguides zijn speciaal ontworpen om die zorgen
                    weg te nemen.
                </p>
            </div>
        </div>
        <div class="row-about">
            <div class="happy-pets">
                <h1 style="text-align: center; font-size: 3em; margin-bottom: 2em; color: black; font-family: var(--font-title);">
                    Happy Pets, Happy Life
                </h1>
                <p style="font-family: var(--font-body);">
                    Gelukkige huisdieren maken gelukkige baasjes. Met onze careguides willen we ervoor zorgen dat
                    jij en je huisdier samen kunnen genieten van een gelukkig en comfortabel leven.<br><br>
                    Bedankt dat je deel uitmaakt van de Caregivers familie. Samen kunnen we het verschil maken! 🐾
                </p>
            </div>
            <div class="happy-pets-image">
                <img src="images/dog_hug.jpg" alt="Hond knuffel" style="width: 100%; border-radius: 8px;">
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
    <div class="wrapper row5">
        <div id="copyright" class="hoc clear">
            <!-- ################################################################################################ -->
            <p class="fl_left">Copyright &copy; 2016 - All Rights Reserved - <a href="#">Domain Name</a></p>
            <p class="fl_right">Template by <a target="_blank" href="http://www.os-templates.com/" title="Free Website Templates">OS Templates</a></p>
            <!-- ################################################################################################ -->
        </div>
    </div>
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
