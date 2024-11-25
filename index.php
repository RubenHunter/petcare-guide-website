<?php
include "connect.php";
?>
<!DOCTYPE html>
<!--
Template Name: Etours
Author: <a href="http://www.os-templates.com/">OS Templates</a>
Author URI: http://www.os-templates.com/
Licence: Free to use under our free template licence terms
Licence URI: http://www.os-templates.com/template-terms
-->
<html>
<head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
<title>Etours</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<link href="styles/layout.css" rel="stylesheet" type="text/css" media="all">
<link href="styles/main.css" rel="stylesheet" type="text/css" media="all">
</head>
<body id="top">
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->

    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- Top Background Image Wrapper -->
    <div class="bgded overlay" style="background-image:url('images/landingbg.jpg');">
      <!-- ################################################################################################ -->
      <?php
      include "navbar.php";
      ?>
      <!-- ################################################################################################ -->
      <!-- ################################################################################################ -->
      <!-- ################################################################################################ -->
      <div id="pageintro" class="hoc clear">
        <!-- ################################################################################################ -->
        <article>
          <h2 class="heading">The Petscare Guide</h2>
          <p>Your place for all things pets!</p>
          <footer>
            <ul class="nospace inline pushright">
              <li><a class="btn" href="blog.php" style="font-size:28px;">Go to blog</a></li>
              <li><a class="btn inverse" href="about.php" style="font-size:28px;">About</a></li>
            </ul>
          </footer>
        </article>
        <!-- ################################################################################################ -->
      </div>
      <!-- ################################################################################################ -->
    </div>
    <!-- End Top Background Image Wrapper -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->

    <!--Lijst dieren CHAT GPT CODE HERE PLS-->

        <div class="container">
            <h1 style="text-align:center; font-size:2.5em; margin-bottom:1em; color: black">Our Pet Care Guides</h1>

            <div class="pet-category">
                <h2>Dogs</h2>
                <h3>Loyal companions who need special care and attention</h3>
                <div class="pet-grid">
                    <!-- Pet 1 -->
                    <a href="careguide.php?pet_name=Canis lupus familiaris" style="text-decoration: none; color: inherit;">
                        <div class="pet-card">
                            <img src="images/dog1.jpg" alt="Pet 1">
                            <h2>Buddy</h2>
                            <p>Canis lupus familiaris</p>
                        </div>
                    </a>

                    <!-- Pet 2 -->
                    <div class="pet-card">
                        <img src="images/dog1.jpg" alt="Pet 2">
                        <h2>Whiskers</h2>
                        <p>Felis catus</p>
                    </div>
                    <!-- Pet 3 -->
                    <div class="pet-card">
                        <img src="images/dog1.jpg" alt="Pet 3">
                        <h2>Chirpy</h2>
                        <p>Melopsittacus undulatus</p>
                    </div>
                    <!-- Pet 4 -->
                    <div class="pet-card">
                        <img src="images/dog1.jpg" alt="Pet 4">
                        <h2>Hopper</h2>
                        <p>Oryctolagus cuniculus</p>
                    </div>
                </div>
            </div>

            <div class="pet-category">
                <h2>Cats</h2>
                <h3>Independent and affectionate friends</h3>
                <div class="pet-grid">
                    <!-- Pet 1 -->
                    <div class="pet-card">
                        <img src="images/cat1.jpg" alt="Pet 1">
                        <h2>Buddy</h2>
                        <p>Canis lupus familiaris</p>
                    </div>
                    <!-- Pet 2 -->
                    <div class="pet-card">
                        <img src="images/cat1.jpg" alt="Pet 2">
                        <h2>Whiskers</h2>
                        <p>Felis catus</p>
                    </div>
                    <!-- Pet 3 -->
                    <div class="pet-card">
                        <img src="images/cat1.jpg" alt="Pet 3">
                        <h2>Chirpy</h2>
                        <p>Melopsittacus undulatus</p>
                    </div>
                    <!-- Pet 4 -->
                    <div class="pet-card">
                        <img src="images/cat1.jpg" alt="Pet 4">
                        <h2>Hopper</h2>
                        <p>Oryctolagus cuniculus</p>
                    </div>
                </div>
            </div>

          <!--Voor nieuwe categorie copy past vanaf hier tot-->
            <div class="pet-category">
                <h2>Birds</h2>
                <h3>Feathered friends who brighten our days</h3>
                <div class="pet-grid">
                    <!-- Pet 1 -->
                    <div class="pet-card">
                        <img src="images/bird1.jpg" alt="Pet 1">
                        <h2>Buddy</h2>
                        <p>Canis lupus familiaris</p>
                    </div>
                    <!-- Pet 2 -->
                    <div class="pet-card">
                        <img src="images/bird1.jpg" alt="Pet 2">
                        <h2>Whiskers</h2>
                        <p>Felis catus</p>
                    </div>
                    <!-- Pet 3 -->
                    <div class="pet-card">
                        <img src="images/bird1.jpg" alt="Pet 3">
                        <h2>Chirpy</h2>
                        <p>Melopsittacus undulatus</p>
                    </div>
                    <!-- Pet 4 -->
                    <div class="pet-card">
                        <img src="images/bird1.jpg" alt="Pet 4">
                        <h2>Hopper</h2>
                        <p>Oryctolagus cuniculus</p>
                    </div>
                </div>
            </div>
            <!--copy tot hier en paste onder en verander de h2 en h3 naar juiste info-->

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
</body>
</html>
