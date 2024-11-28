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
<title>PetsCareGuides</title>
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

            <?php
            $sql = "SELECT * FROM pet_category";
            $resultaat = $mysqli->query($sql);
            $aantal = "SELECT COUNT(*) FROM pet_category";
            $result = mysqli_query($mysqli, $aantal);
            $rows = mysqli_fetch_row($result);
            $amount = $rows[0];
            if ($amount == 0) {
                print '<h2>There are no pets</h2>';
            }else{
                while($row = $resultaat->fetch_assoc()){
                    $sql2 = "SELECT * FROM pet_category WHERE category_id = '".$row["category_id"]."'";
                    $resultaat2 = $mysqli->query($sql2);
                    $row2 = $resultaat2->fetch_assoc();
                    print '
                    <div class="pet-category">
                        <h2>'.$row["category_name"].'</h2>
                        <h3>'.$row["category_description"].'</h3>
                        <div class="pet-grid">
                    ';

                    $sql3 = "SELECT * FROM pet_care_guides WHERE category = '".$row["category_name"]."'";
                    $resultaat3 = $mysqli->query($sql3);
                    $aantal2 = "SELECT COUNT(*) FROM pet_care_guides WHERE category = '".$row["category_name"]."'";
                    $result2 = mysqli_query($mysqli, $aantal2);
                    $rows2 = mysqli_fetch_row($result2);
                    $amount2 = $rows2[0];
                    if ($amount2 == 0){
                        print '
                         <h2>There are no pets in this category available yet.</h2>
                             
                         </div>
                        
                         
                        ';
                    }else{
                        while($row3 = $resultaat3->fetch_assoc()){

                            $sql4 = "SELECT * FROM pet_care_guides WHERE id = '".$row3["id"]."'";
                            $resultaat4 = $mysqli->query($sql4);
                            $row4 = $resultaat4->fetch_assoc();

                            print '
                            <a href="careguide.php?pet_name='.$row4["scientific_name"].'" style="text-decoration: none; color: inherit;">
                                <div class="pet-card">
                                    <img src="images/dog1.jpg" alt="Pet 1">
                                    <h2>'.$row4["name"].'</h2>
                                    <p>'.$row4["scientific_name"].'</p>
                                </div>
                            </a>
                            </div>
                            ';
                        }
                    }
                    print '</div>';

                }

            }
            print '</div>';


            ?>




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
