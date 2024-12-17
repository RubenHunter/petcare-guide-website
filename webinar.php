<?php
include "connect.php";
date_default_timezone_set('UTC');
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Webinar</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="styles/main.css" rel="stylesheet" type="text/css" media="all">
    <link href="styles/layout.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
</head>
<body id="top">
<?php
if (isset($_POST["submit_comment"])){
    $comment_poster = $_POST["name_commenter"];
    $comment = $_POST["comment_post"];
    $comment_date = date('Y-m-d H:i:s'); // Manually generate the timestamp

    $sql = "INSERT INTO webinar_comments (commenter_name, comment_content, comment_date) VALUES ('".$comment_poster."', '".$comment."', '".$comment_date."')";
    if ($mysqli->query($sql)) {
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }
}
?>

<!-- Top Background Image Wrapper -->
    <div class="overlay">
        <!-- ################################################################################################ -->
        <?php
        include "navbar.php";
        ?>

        <div class="page-title foodBanner">
            <div class="container text-center">
                <p>Webinar</p>
            </div>
        </div>
        <div class="scroll-arrow">
            <a href="#target-section">
                <span>&#x2193;</span> Click to Scroll
            </a>
        </div>
    </div>

    <!--Content pagina hier-->
    <div class="container" id="target-section">
        <div class="title-wrapper">
            <h2 style="text-align: center; margin-bottom: 20px;">Webinar: The Overpopulation of Animal Shelters</h2>
        </div>
        <div class="video-wrapper">
            <iframe
                    src="https://www.youtube.com/embed/rQpb6kVtV2M"
                    style="width: 100%; height: auto; max-width: 1200px; aspect-ratio: 16/9; margin: 0 auto; display: block;"
                    title="Webinar: The Overpopulation of Animal Shelters"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
            </iframe>
        </div>
    </div>

    <div class="container">
        <?php
        $sql = "SELECT * FROM webinar_comments";
        $resultaat = $mysqli->query($sql);
        $aantal = "SELECT COUNT(*) FROM webinar_comments";
        $result = mysqli_query($mysqli, $aantal);
        $rows = mysqli_fetch_row($result);
        $amount = $rows[0];
        if ($amount == 0){
            echo '<p>No Comments on this webinar yet. Be the first!</p>';

        }else{
            print '
            <h2 style=" text-align: center;
    margin-bottom: 20px;
    color: #333;">Comment section for the webinar ('.$amount.')</h2>
            ';
            while ($row = $resultaat->fetch_assoc()){
                $sql2 = "SELECT * FROM webinar_comments WHERE comment_id = '".$row["comment_id"]."'";
                $resultaat2 = $mysqli->query($sql2);
                $row2 = $resultaat2->fetch_assoc();
                // Format the comment_date using PHP's date() function
                $formatted_date = date("F j, Y \a\\t g:ia", strtotime($row2["comment_date"]));
                print '
                                    <div class="be-comment">
                                        <div class="be-comment-content">
                                            <span class="be-comment-name">
                                                <a href="#"><b>'. $row2["commenter_name"] .'</b></a>
                                            </span>
                                            <span class="be-comment-time">
                                                <i class="fa fa-clock-o"></i>
                                                '. $formatted_date .'
                                            </span>
                                            <p class="be-comment-text">
                                                '. $row2["comment_content"] .'
                                            </p>
                                        </div>
                                    </div>
                                    
                                ';
            }
        }
        print '
                <form class="form-block" action="webinar.php" method="post">
                <div class="row">
                    <p>Leave your comment here.</p>
                    <div class="col-xs-12 col-sm-6">
                                            <div class="form-group fl_icon">
                                                <div class="icon"><i class="fa fa-user"></i></div>
                                                <input class="form-input" required="" type="text" placeholder="Your name" id="name_commenter" name="name_commenter" maxlength="255" minlength="1">
                                            </div>
                                        </div>
                                        <div class="col-xs-12">
                                            <div class="form-group">
                                                <textarea class="form-input" required="" placeholder="Your Comment" id="comment_post" name="comment_post" maxlength="10000" minlength="1"></textarea>
                                            </div>
                                        </div>
                                      
                                        <div style="text-align: center;">
                                            <input type="submit" name="submit_comment" style="display: inline-block; padding: 8px 50px; background-color: var(--primary1); color: var(--dark); border-radius: 5px; text-decoration: none; border-color:#00000000" class="btn btn-primary">
                                        </div>
                                    </div>
                                </form>
                            </div>
        ';

        ?>

    </div>

<div class="wrapper row4">
        <?php
        include "footer.php";
        ?>
    </div>
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->
    <!-- ################################################################################################ -->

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
