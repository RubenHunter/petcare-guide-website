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
if (isset($_GET['pet_name'])) {
    $pet_name = $_GET['pet_name']; // Neem de naam van de url
    //print $pet_name;
    //Neem alle informatie van de pet met dezelfde naam.
    $sql = "SELECT * FROM pet_care_guides WHERE scientific_name = '".$pet_name."'";
    $resultaat = $mysqli->query($sql);
    $row = $resultaat->fetch_assoc();
    //steek deze info nu in de juiste variables.
    $name = $row["name"];
    $scientific_name = $row["scientific_name"];
    $banner = $row["banner_img"];
    if ($banner == ""){
        $banner = "bannerdog2.jpg";
    }
    $pet_img = $row["pet_img"];
    $category = $row["category"];
    $size = $row["size"];
    $lifespan = $row["lifespan"];
    $activity_level = $row["activity_level"];
    $origin = $row["origin"];
    $care_level = $row["care_level"];
    $temperature_AND_humidity_range = $row["temperature&humidity_range"];
    $description = $row["description"];
    $diet = $row["diet"];
    $how_to_care = $row["how_to_care"];


} else{
    print 'er is iets fout gegaan';
    $banner = "bannerdog2.jpg";
}

if (isset($_POST["submit_forum"])){
    $pet_name = $_POST["pet_name"];
    $poster = $_POST["poster_name"];
    $title = $_POST["subject"];
    $content = $_POST["content"];
    /*print $poster;
    print $subject;
    print $content;
    print $pet_name;
    */
    $mysqli->query("SET time_zone = '+02:00';");

    $sql = "INSERT INTO forum_post (forum_post_title, forum_post_pet, forum_post_poster, forum_post_content, post_date) VALUES ('".$title."', '".$pet_name."', '".$poster."', '".$content."', NOW())";
    if ($mysqli->query($sql)) {
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }

    // Redirect to the same page to avoid resubmission on refresh
    header("Location: ?pet_name=" . urlencode($pet_name));
    exit();
}

if (isset($_POST["submit_comment"])){
    $pet_name = $_POST["pet_name"];
    $comment_poster = $_POST["name_commenter"];
    $comment = $_POST["comment_post"];
    $forum_post_id = $_POST["forum_id"];

    $mysqli->query("SET time_zone = '+02:00';");
    $sql = "INSERT INTO forum_comments (forum_post_id, commenter_name, comment_content, comment_date) VALUES ('".$forum_post_id."', '".$comment_poster."', '".$comment."', NOW())";
    if ($mysqli->query($sql)) {
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }

    // Redirect to the same page to avoid resubmission on refresh
    header("Location: ?pet_name=" . urlencode($pet_name));
    exit();
}

?>
<!-- Top Background Image Wrapper -->
    <div class="overlay">
        <!-- ################################################################################################ -->
        <?php
        include "navbar.php";
        ?>
        <!--Verander background url met php later-->
        <div class="page-title petBanner" style="background: url('images/CareGuides/<?php echo $banner; ?>') no-repeat fixed 0 0;">
            <div class="container text-center">
                <p><!--met php naam pet hier--><?php echo $name; ?></p>
            </div>
        </div>
    </div>

    <!--Content pagina hier-->
    <div class="container" style="width: 75%">
        <!--TODO: breadcrumbs met scroll links to id-->
        <div class="pet-header">
            <h1><?php echo $name; ?></h1>
            <p><em><?php echo $scientific_name; ?></em></p>
        </div>
        <div class="CareGuideContainer">
            <div class="image-container">
                <img src="images/CareGuides/<?php echo $pet_img; ?>" alt="<?php echo $name; ?>">
            </div>

            <div class="info-container">
                <div class="info-grid">
                    <div class="info-card">
                        <span class="icon" data-tooltip="Name">🏷️</span>
                        <span class="value"><?php echo $name; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon" data-tooltip="Activity Level">🏃</span>
                        <span class="value"><?php echo $activity_level; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon" data-tooltip="Scientific Name">🧬</span>
                        <span class="value"><?php echo $scientific_name; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon"data-tooltip="Temperature&Humidity">🌡️</span>
                        <span class="value"><?php echo $temperature_AND_humidity_range; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon" data-tooltip="Size">📏</span>
                        <span class="value"><?php echo $size; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon" data-tooltip="Origin">🌍</span>
                        <span class="value"><?php echo $origin; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon" data-tooltip="Lifespan">⏳</span>
                        <span class="value"><?php echo $lifespan; ?></span>
                    </div>
                    <div class="info-card">
                        <span class="icon"data-tooltip="Care Level">🎓</span>
                        <span class="value"><?php echo $care_level; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sections-container">
            <!-- Food Section -->
            <div class="section food-section">
                <h2>Food 🍖</h2>
                <p>
                    <?php echo $diet; ?>
                </p>
            </div>

            <!-- How to Care Section -->
            <div class="section care-section">
                <h2>How to Care 🛁</h2>
                <p>
                    <?php echo $how_to_care; ?>
                </p>
            </div>

            <!-- Description Section -->
            <div class="section description-section">
                <h2>Description 🎉</h2>
                <p>
                    <?php echo $description; ?>
                </p>
            </div>
        </div>
    </div>

    <!--Forum here-->
    <div class="container" style="padding-top: 20px">
        <h2 style=" text-align: center;
    margin-bottom: 20px;
    color: #333;">Forum for <?php echo htmlspecialchars($pet_name); ?></h2>
        <div class="forum-section">
            <form action="careguide.php" method="post" class="forum-form">
                <input type="hidden" name="pet_name" value="<?php echo htmlspecialchars($pet_name); ?>">

                <div class="form-left">
                    <div class="form-group">
                        <label for="poster_name">Your Name:</label>
                        <input type="text" id="poster_name" name="poster_name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject:</label>
                        <input type="text" id="subject" name="subject" placeholder="Enter the subject title" required>
                    </div>
                </div>
                <div class="form-right">
                    <div class="form-group form-content">
                        <label for="content">Content:</label>
                        <textarea id="content" name="content" rows="5" placeholder="Enter your post content" required></textarea>
                    </div>
                </div>
                <button type="submit" name="submit_forum" class="post-button">Post</button>
            </form>

            <div class="forum-posts">
                <h3>All Posts for <?php echo htmlspecialchars($pet_name); ?></h3>
                <?php
                $sql = "SELECT * FROM forum_post WHERE forum_post_pet = '".$pet_name."'";
                $resultaat = $mysqli->query($sql);
                $aantal = "SELECT COUNT(*) FROM forum_post WHERE forum_post_pet = '".$pet_name."'";
                $result = mysqli_query($mysqli, $aantal);
                $rows = mysqli_fetch_row($result);
                $amount = $rows[0];
                if ($amount == 0){
                    echo '<p>No posts yet. Be the first to post about ' . htmlspecialchars($pet_name) . '!</p>';
                }else{
                    print '
                    <div>
                    ';
                    while ($row = $resultaat->fetch_assoc()){
                        $sql2 = "SELECT * FROM forum_post WHERE forum_post_id = '".$row["forum_post_id"]."'";
                        $resultaat2 = $mysqli->query($sql2);
                        $row2 = $resultaat2->fetch_assoc();
                        print '
                        <div class="forum-post">
                            <p><span title="Subject/title">📋</span><strong>'.$row2["forum_post_title"].'</strong></p>
                            <p><span title="Poster">✏️</span><i>'.$row2["forum_post_poster"].'</i></p>
                            <p><span title="Pet">🐾</span><strong>'.$row2["forum_post_pet"].'</strong></p><hr>
                            <p>'.$row2["forum_post_content"].'</p>
                            <p><span title="Time Posted"></span>'.$row2["post_date"].'</p>
                        </div>    
                        ';

                        //loop voor alle comments per forum post
                        $sql3 = "SELECT * FROM forum_comments WHERE forum_post_id = '".$row["forum_post_id"]."'";
                        $resultaat3 = $mysqli->query($sql3);
                        $aantal2 = "SELECT COUNT(*) FROM forum_comments WHERE forum_post_id = '".$row["forum_post_id"]."'";
                        $result2 = mysqli_query($mysqli, $aantal2);
                        $rows2 = mysqli_fetch_row($result2);
                        $amount2 = $rows2[0];
                        if ($amount2 == 0){
                            print '
                            <div>
                                <h3>Seems like there are no comments on this post yet! Be the first :)</h3>
                                <div class="be-comment-block">
                                    <div class="be-comment">
                                        <div class="be-comment-content">
                                        </div>
                                    </div>
                            ';
                        }else{
                            print '
                            <div>
                                <div class="be-comment-block">
                                    <h1 class="comments-title"Comments ('.$amount2.')>
                            ';
                            while ($row3 = $resultaat3->fetch_assoc()){
                                $sql4 = "SELECT * FROM forum_comments WHERE comment_id = '".$row3["comment_id"]."'";
                                $resultaat4 = $mysqli->query($sql4);
                                $row4 = $resultaat4->fetch_assoc();
                                // Format the comment_date using PHP's date() function
                                $formatted_date = date("F j, Y \a\\t g:ia", strtotime($row4["comment_date"]));

                                //TODO: border comment weg en shadowbox gebruiken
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
                            <form class="form-block" action="careguide.php" method="post">
                            <input type="hidden" name="pet_name" value="'.$pet_name.'">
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
                                        <input type="hidden" name="forum_id" value="'. $row["forum_post_id"] .'">
                                        <div style="text-align: center;">
                                            <input type="submit" name="submit_comment" style="display: inline-block; padding: 8px 50px; background-color: var(--primary1); color: var(--dark); border-radius: 5px; text-decoration: none; border-color:#00000000" class="btn btn-primary">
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


