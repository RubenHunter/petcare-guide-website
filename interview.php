<?php
include "connect.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Interview</title>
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
                <p>Interview</p>
            </div>
        </div>
        <div class="scroll-arrow">
            <a href="#target-section">
                <span>&#x2193;</span> Click to Scroll
            </a>
        </div>
    </div>

    <!--Content pagina hier-->
    <div class="container">
        <div class="int-preface-section">
        <h3>Een interview met een dierenarts assistente</h3>
        <div style="display:flex;">
            <div>
        <p>
        Nadia Lomelino is een dierenarts assistente die werkt in de dierenpraktijk 'Animoretus'. Ze is reeds afgestudeerd en werkt er sinds 5 maanden geleden als haar eerste baan. We hebben met haar een interview gevoerd waar we een blik krijgen naar alle moeilijkheden die zich vandaag de dag nog bevinden in de dierenverzorgingssector. Ze blijft er echter bij om er te blijven werken uit de liefde voor het vak en de dieren die ze helpt.
        </p>
        
        <h4>Uit dit interview hebben we enkele belangrijke lessen geleerd:</h4>
        <p><i>Financiële en structurele problemen in de sector</i><br/>Nadia benoemt de structurele onderbetaling van dierenartsen en assistenten. Het statuut van dierenartsen (schijnzelfstandigheid) maakt het financieel zwaar, ondanks de grote verantwoordelijkheid en expertise die nodig zijn voor het werk.
        </p>
        <p>
        <i>Dierenbezit is geen luxe, maar een verantwoordelijkheid</i><br/>

    Nadia maakt het duidelijk dat dierenzorg vaak wordt gezien als een "luxeproduct", terwijl dieren een grote rol kunnen spelen in het welzijn van mensen. Tegelijk benadrukt ze dat dieren houden een verantwoordelijkheid is en geen impulsbeslissing mag zijn.
        </p>
        <p>
        <i>Medische en praktische zorg voor dieren</i><br/>

Les: Nadia benoemt de noodzaak om huisdieren goed te verzorgen, bijvoorbeeld met regelmatige ontworming, vlooienbehandelingen, sterilisatie en vaccinatie. Ze waarschuwt ook dat verwaarlozing hiervan kan leiden tot ernstige gezondheidsproblemen.
        </div>
        <img src="interview/nadia.png" style="width: 38rem; height: 50rem; padding: 2rem">
</div>
    <h2>"Je bent met levende wezens bezig. Als je dat niet met liefde kunt verzorgen, doe dat dan ook gewoon niet."</h2>
</div>
        <hr/>
        <div class="int-audio-section">
        <h3 style="flex: 1;">Beluister het interview:</h3>
        <audio controls style="width: 90%; flex:3; align-self:center;">
            <source src="interview/interview_cropped.ogg" type="audio/ogg">
            <source src="interview/interview_cropped.wav" type="audio/wav">
            Your browser does not support the audio element.
        </audio> 
        </div>
        <hr/>
        <div class="transcription-section" >
            <h3 style="text-align: center; margin-top: 30px; margin-bottom: 20px;">Interview Transcription</h3>
            <div class="transcription-content">
                <p><b>Lees een transcript van het interview met Nadia:</b></p>
                <?php include "interview_transcript.php"; ?>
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
    <a id="backtotop" href="#top"><i class="fa fa-chevron-up"></i></a>
    <!-- JAVASCRIPTS -->
    <script src="scripts/jquery.min.js"></script>
    <script src="scripts/jquery.backtotop.js"></script>
    <script src="scripts/jquery.mobilemenu.js"></script>
    <script src='https://netdna.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js'></script>
</body>
</html>
