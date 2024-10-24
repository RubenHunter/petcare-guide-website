<?php
include "connect.php";
?>
<!DOCTYPE html>
<html>
<head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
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
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- Top Background Image Wrapper -->
    <div class="bgded overlay" style="background-image:url('images/demo/backgrounds/01.png');">
        <!-- ################################################################################################ -->
        <?php
        include "navbar.php";
        ?>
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
                    <h3>By <span style="color:var(--primary1)">'. $row2["blog_entry_author"] .'</span></h3>
                    <!-- blog content-->
                    <div class="blog-content">
                        <p align="justify">'. $row2["blog_entry_content"] .'</p>
                    </div>
                
            ';

            print '<hr/>';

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
                <h2 style="text-align: center; max-width: 90%; font-size:3rem;">Seems like there are no comments on this blog yet!<br/>Check back in later.</h2>
                <div class="be-comment-block">
                <div class="be-comment">
                        <div class="be-comment-content">
                        </div>
                    </div>
                ';
            } else {
                print '
                <div class="container" style="padding-top:5px; padding-bottom: 5px;">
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
                            <input type="submit" name="submit" style="display: inline-block; padding: 8px 50px; background-color: var(--primary1); color: var(--dark); border-radius: 5px; text-decoration: none; border-color:#00000000" class="btn btn-primary">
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


