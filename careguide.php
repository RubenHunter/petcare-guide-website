<?php
//banner_img, pet_img, category, name, scientific_name, size, lifespan, activity_level, origin, care_level, temperature&humidity_range, description, diet, how_to_care
include "connect.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>CareGuide</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="styles/main.css" rel="stylesheet" type="text/css" media="all">
    <link href="styles/layout.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="top">
<?php


?>
<!-- Top Background Image Wrapper -->
    <div class="overlay">
        <!-- ################################################################################################ -->
        <?php
        include "navbar.php";
        ?>
        <!--Verander background url met php later-->
        <div class="page-title petBanner" style="background: url('images/bannerdog2.jpg') no-repeat fixed 0 0;">
            <div class="container text-center">
                <p><!--met php naam pet hier-->Test</p>
            </div>
        </div>
    </div>

    <!--Content pagina hier-->

<div class="container" style="width: 75%">
    <div class="pet-header">
        <h1>German Shepherd</h1>
        <p><em>Canis lupus familiaris</em></p>
    </div>
    <div class="CareGuideContainer">
        <div class="image-container">
            <img src="images/dog1.jpg" alt="German Shepherd">
        </div>

        <div class="info-container">
            <div class="info-grid">
                <div class="info-card">
                    <span class="icon" data-tooltip="Name">🏷️</span>
                    <span class="value">German Shepherd</span>
                </div>
                <div class="info-card">
                    <span class="icon" data-tooltip="Activity Level">🏃</span>
                    <span class="value">High; needs 1–2 hours of daily exercise</span>
                </div>
                <div class="info-card">
                    <span class="icon" data-tooltip="Scientific Name">🧬</span>
                    <span class="value">Canis lupus familiaris</span>
                </div>
                <div class="info-card">
                    <span class="icon"data-tooltip="Temperature&Humidity">🌡️</span>
                    <span class="value">Comfortable at 59–77°F (15–25°C) indoors with a Moderate humidity (40–60%)</span>
                </div>
                <div class="info-card">
                    <span class="icon" data-tooltip="Size">📏</span>
                    <span class="value">22–26 inches (55–65 cm)</span>
                </div>
                <div class="info-card">
                    <span class="icon" data-tooltip="Origin">🌍</span>
                    <span class="value">Germany</span>
                </div>
                <div class="info-card">
                    <span class="icon" data-tooltip="Lifespan">⏳</span>
                    <span class="value">9–13 years</span>
                </div>
                <div class="info-card">
                    <span class="icon"data-tooltip="Care Level">🎓</span>
                    <span class="value">Intermediate; requires training and socialization</span>
                </div>
            </div>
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


