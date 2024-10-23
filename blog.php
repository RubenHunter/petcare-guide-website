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
</head>
<body id="top">
<?php
if (isset($_POST["submit"])){
    $name = $_POST["name"];
    $comment = $_POST["comment"];
    $blogid = $_POST["blogid"];
    //print' '.$name.', '.$comment.', '.$blogid.' ';
    $sql = "INSERT INTO blog_comments (blog_entry_id, commenter_name, comment_content, comment_date) VALUES ('". $blogid ."', '". $name ."','". $comment ."', NOW())";
    if ($mysqli->query($sql)) {
        echo "New comment added successfully!";
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }
}

?>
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
    <!-- php code -->
    <?php
    $sql ="SELECT * FROM blog_entry";
    $resultaat = $mysqli->query($sql);
    $aantal = "SELECT COUNT(*) FROM blog_entry";
    $result = mysqli_query($mysqli, $aantal);
    $rows = mysqli_fetch_row($result);
    $amount = $rows[0];
    if ($amount == 0) {
        print '
    <h2 style="text-align: center">Seems like there are no blog posts yet! Check back in later.</h2>
    ';
    } else {
        print '<div class="container">';
        while($row = $resultaat->fetch_assoc()){
            $sql2 = "SELECT * FROM blog_entry WHERE blog_entry_id = '" . $row["blog_entry_id"] . "'";
            $resultaat2 = $mysqli->query($sql2);
            $row2 = $resultaat2->fetch_assoc();
            print'
            
                <div class="blog-entry">
                    <!-- blog title -->
                    <h2>'. $row2["blog_entry_title"] .'</h2>
                    <!-- blog author-->
                    <p><strong>Author: </strong>'. $row2["blog_entry_author"] .'</p>
                    <!-- blog content-->
                    <div class="blog-content">
                        <p align="justify">'. $row2["blog_entry_content"] .'</p>
                    </div>
                
            ';

            //Second loop for the comments per blog post
            $sql3 = "SELECT * FROM blog_comments WHERE blog_entry_id = '" . $row["blog_entry_id"] . "'";
            $resultaat3 = $mysqli->query($sql3);
            $aantal2 = "SELECT COUNT(*) FROM blog_comments WHERE blog_entry_id = '" . $row["blog_entry_id"] ."'";
            $result2 = mysqli_query($mysqli, $aantal2);
            $rows2 = mysqli_fetch_row($result2);
            $amount2 = $rows2[0];
            if ($amount2 == 0){
                print '
                <div class="container" style="padding-top:30px; padding-bottom: 5px;">
                <h2 style="text-align: center; max-width: 90%;">Seems like there are no comments on this blog yet! Check back in later.</h2>
                <div class="be-comment-block">
                <div class="be-comment">
                        <div class="be-comment-content">
                        </div>
                    </div>
                ';
            } else {
                print '
                <div class="container" style="padding-top:30px; padding-bottom: 5px;">
                    <div class="be-comment-block">
                        <h1 class="comments-title">Comments ('. $amount2 .')</h1>
                ';
                while($row3 = $resultaat3->fetch_assoc()){
                    $sql4 = "SELECT * FROM blog_comments WHERE comment_id = '". $row3["comment_id"] ."'";
                    $resultaat4 = $mysqli->query($sql4);
                    $row4 = $resultaat4->fetch_assoc();
                    // Format the comment_date using PHP's date() function
                    $formatted_date = date("F j, Y \a\\t g:ia", strtotime($row4["comment_date"]));

                    print '
                    <div class="be-comment">
                        <div class="be-comment-content">
                            <span class="be-comment-name">
                                <a href="#"><b>'. $row4["commenter_name"] .'</b></a>
                            </span>
                            <span class="be-comment-time">
                                <i class="fa fa-clock-o"></i>
                                '. $formatted_date .'
                            </span>
                            <p class="be-comment-text">
                                '. $row4["comment_content"] .'
                            </p>
                        </div>
                    </div>
                    
                    
                    ';
                }
            }
            print '
            <form class="form-block" action="blog.php" method="post">
                    <div class="row">
                        <p>Leave your comment here.</p>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group fl_icon">
                                <div class="icon"><i class="fa fa-user"></i></div>
                                <input class="form-input" required="" type="text" placeholder="Your name" id="name" name="name" maxlength="255" minlength="1">
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="form-group">
                                <textarea class="form-input" required="" placeholder="Your Comment" id="comment" name="comment" maxlength="10000" minlength="1"></textarea>
                            </div>
                        </div>
                        <input type="hidden" name="blogid" value="'. $row["blog_entry_id"] .'">
                        <div style="text-align: center;">
                            <input type="submit" name="submit" style="display: inline-block; padding: 8px 50px; background-color: #007bff; color: white; border-radius: 5px; text-decoration: none;" class="btn btn-primary">
                        </div>
                    </div>
                </form>
                </div>
               </div>
        </div>  
     
                ';
        }
    print '</div>';
    }



    ?>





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


