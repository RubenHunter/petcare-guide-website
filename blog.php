<?php
include "connect.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="styles/main.css" rel="stylesheet" type="text/css" media="all">
    <link href="styles/layout.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">
    <script src='https://netdna.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js'></script>
</head>
<body id="top">
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
    <div class="wrapper row0">
        <div id="topbar" class="hoc clear">
            <!-- ################################################################################################ -->
            <div class="fl_left">
                <ul class="faico clear">
                    <li><a class="faicon-facebook" href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a class="faicon-pinterest" href="#"><i class="fa fa-pinterest"></i></a></li>
                    <li><a class="faicon-twitter" href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a class="faicon-dribble" href="#"><i class="fa fa-dribbble"></i></a></li>
                    <li><a class="faicon-linkedin" href="#"><i class="fa fa-linkedin"></i></a></li>
                    <li><a class="faicon-google-plus" href="#"><i class="fa fa-google-plus"></i></a></li>
                    <li><a class="faicon-rss" href="#"><i class="fa fa-rss"></i></a></li>
                </ul>
            </div>
            <!-- ################################################################################################ -->
        </div>
    </div>
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- Top Background Image Wrapper -->
    <div class="bgded overlay" style="background-image:url('images/demo/backgrounds/01.png');">
        <!-- ################################################################################################ -->
        <div class="wrapper row1">
            <header id="header" class="hoc clear">
                <!-- ################################################################################################ -->
                <div id="logo" class="fl_left">
                    <h1><a href="index.php">Pet Care Guides</a></h1>
                </div>
                <nav id="mainav" class="fl_right">
                    <ul class="clear">
                        <li class="active"><a href="index.php">Home</a></li>
                        <li><a class="drop" href="#">Pages</a>
                            <ul>
                                <li><a href="gallery.php">Gallery</a></li>
                                <li><a href="full-width.php">Full Width</a></li>
                                <li><a href="sidebar-left.php">Sidebar Left</a></li>
                                <li><a href="sidebar-right.php">Sidebar Right</a></li>
                                <li><a href="basic-grid.php">Basic Grid</a></li>
                            </ul>
                        </li>
                        <li><a class="drop" href="#">Dropdown</a>
                            <ul>
                                <li><a href="#">Level 2</a></li>
                                <li><a class="drop" href="#">Level 2 + Drop</a>
                                    <ul>
                                        <li><a href="#">Level 3</a></li>
                                        <li><a href="#">Level 3</a></li>
                                        <li><a href="#">Level 3</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Level 2</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Link Text</a></li>
                        <li><a href="#">Link Text</a></li>
                    </ul>
                </nav>
                <!-- ################################################################################################ -->
            </header>
        </div>
        <!-- ################################################################################################ -->
        <!-- ################################################################################################ -->
        <!-- ################################################################################################ -->

        <!-- ################################################################################################ -->
    </div>

    <div class="page-title foodBanner">
        <div class="container text-center">
            <p>Blog</p>
        </div>
    </div>

    <!-- blog -->

    <div class="container">
        <div style="border-radius: 10px; padding: 20px; box-shadow: 2px 2px 2rem rgba(0, 0, 0, 0.8); margin-bottom: 30px; background-color: gray;     color: #151517;">
            <!-- blog title -->
            <h2 style="margin-top: 0; padding-left: 10px;">Blog Title Goes Here</h2>
            <!-- blog author-->
            <p style="padding-left: 10px;"><strong>Author:</strong> John Doe</p>
            <!-- blog content-->
            <div style="background-color: #f9f9f9; padding: 15px; border-radius: 10px;">
                <p style="line-height: 1.6;">This is where the blog content goes. You can paste your 500-word blog post here. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ut eros nisi. Curabitur tristique libero a lorem efficitur, ut pharetra orci viverra. Sed varius ligula non lacus convallis, at ultricies ipsum pulvinar. Aliquam erat volutpat. Donec at felis nec odio tincidunt fermentum a sit amet lorem. Quisque vulputate orci at elit luctus, a lobortis mi aliquet.</p>
            </div>


            <div class="container" style="padding-top:30px; padding-bottom: 5px;">
                <div class="be-comment-block">
                    <h1 class="comments-title">Comments (3)</h1>
                    <div class="be-comment">
                        <div class="be-comment-content">
                            <span class="be-comment-name">
                                <a href="#"><b>Ravi Sah</b></a>
                            </span>
                            <span class="be-comment-time">
                                <i class="fa fa-clock-o"></i>
                                May 27, 2015 at 3:14am
                            </span>
                            <p class="be-comment-text">
                                Pellentesque gravida tristique ultrices.
                                Sed blandit varius mauris, vel volutpat urna hendrerit id.
                                Curabitur rutrum dolor gravida turpis tristique efficitur.
                            </p>
                        </div>
                    </div>
                    <div class="be-comment">

                        <div class="be-comment-content">
                            <span class="be-comment-name">
                                <a href="#"><b>Phoenix, the Creative Studio</b></a>
                            </span>
                            <span class="be-comment-time">
                                <i class="fa fa-clock-o"></i>
                                May 27, 2015 at 3:14am
                            </span>
                            <p class="be-comment-text">
                                Nunc ornare sed dolor sed mattis. In scelerisque dui a arcu mattis, at maximus eros commodo. Cras magna nunc, cursus lobortis luctus at, sollicitudin vel neque. Duis eleifend lorem non ant. Proin ut ornare lectus, vel eleifend est. Fusce hendrerit dui in turpis tristique blandit.
                            </p>
                        </div>
                    </div>
                    <div class="be-comment">
                        <div class="be-comment-content">
                            <span class="be-comment-name">
                                <a href="#"><b>Cüneyt ŞEN</b></a>
                            </span>
                            <span class="be-comment-time">
                                <i class="fa fa-clock-o"></i>
                                May 27, 2015 at 3:14am
                            </span>
                            <p class="be-comment-text">
                                Cras magna nunc, cursus lobortis luctus at, sollicitudin vel neque. Duis eleifend lorem non ant
                            </p>
                        </div>
                    </div>
                    <form class="form-block">
                        <div class="row">
                            <p>Leave your comment here.</p>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group fl_icon">
                                    <div class="icon"><i class="fa fa-user"></i></div>
                                    <input class="form-input" type="text" placeholder="Your name">
                                </div>
                            </div>
                            <div class="col-xs-12">
                                <div class="form-group">
                                    <textarea class="form-input" required="" placeholder="Your Comment"></textarea>
                                </div>
                            </div>
                            <div style="text-align: center;">
                                <a style="display: inline-block; padding: 8px 50px; background-color: #007bff; color: white; border-radius: 5px; text-decoration: none;" class="btn btn-primary">Submit</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <!-- Blog Post Section -->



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


