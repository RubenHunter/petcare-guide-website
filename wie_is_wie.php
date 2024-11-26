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
    </div>

    <!--Content pagina hier-->
    <div class="container">
        <h1 style="text-align: center; font-size: 3em; margin-bottom: 2em; color: black; font-family: var(--font-title);">
            Ons Team
        </h1>

        <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 2rem; margin-top: 2rem;">
            <!-- Team Member 1 -->
            <div style="text-align: center; max-width: 250px;">
                <img src="images/bird1.jpg" alt="Team Member 1" style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
                <h2 style="font-size: 2em; font-weight: 600; color: var(--primary1); font-family: var(--font-header);">
                    Ashley Vaneynde
                </h2>
                <p style="font-size: 1.5em; color: darkgray; font-family: var(--font-header);">Projectmanager</p>
                <p style="font-size: 1.5em; color: gray; font-family: var(--font-header);">Lievelingsdier: xxx</p>
            </div>
            <!-- Team Member 2 -->
            <div style="text-align: center; max-width: 250px;">
                <img src="images/cat1.jpg" alt="Team Member 2" style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
                <h2 style="font-size: 2em; font-weight: 600; color: var(--primary1); font-family: var(--font-header);">
                    Ruben Moons
                </h2>
                <p style="font-size: 1.5em; color: darkgray; font-family: var(--font-header);">Hoofdontwikkelaar</p>
                <p style="font-size: 1.5em; color: gray; font-family: var(--font-header);">Lievelingsdier: xxx</p>
            </div>
            <!-- Team Member 3 -->
            <div style="text-align: center; max-width: 250px;">
                <img src="images/dog1.jpg" alt="Team Member 3" style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
                <h2 style="font-size: 2em; font-weight: 600; color: var(--primary1); font-family: var(--font-header);">
                    Matti Lehtinen
                </h2>
                <p style="font-size: 1.5em; color: darkgray; font-family: var(--font-header);">Hoofdontwerper</p>
                <p style="font-size: 1.5em; color: gray; font-family: var(--font-header);">Lievelingsdier: xxx</p>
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
