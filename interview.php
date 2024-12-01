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
    </div>

    <!--Content pagina hier-->
    <div class="container">
        <div class="video-wrapper">
            <video controls autoplay muted style="width: 100%; height: auto; max-width: 1200px; margin: 0 auto; display: block;">
                <source src="promovideo/placeholder.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <div class="transcription-section">
            <h3 style="text-align: center; margin-top: 30px; margin-bottom: 20px;">Video Transcription</h3>
            <div class="transcription-content">
                <!--per <p> tag 1 persoon spreekt, <strong> tag voor de timestamp en <i> tag voor de naam van de spreker-->
                <p>
                    <strong>00:00–00:10: <i>Ruben:</i></strong> Welcome to our video about shelters. In this video, we will explore the importance of shelters for animals and how they provide safety and care.
                </p>
                <p>
                    <strong>00:11–00:30: <i>Interviewie:</i></strong> Shelters play a crucial role in helping stray animals. They offer a safe space, medical attention, and sometimes even training to help animals find new homes.
                </p>
                <p>
                    <strong>00:31–00:50: <i>Ashley:</i></strong> Here at [Shelter Name], we focus on rescuing, rehabilitating, and rehoming animals in need. You'll meet some of the amazing pets waiting for their forever homes.
                </p>
                <p>
                    <strong>00:51–End: <i>Interviewie:</i></strong> Thank you for watching and learning about the role of shelters. Consider adopting or volunteering at your local shelter to make a difference!
                </p>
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
