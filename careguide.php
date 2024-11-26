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
    print $pet_name;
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
            <form action="" method="post" class="forum-form">
                <div class="form-left">
                    <div class="form-group">
                        <label for="poster_name">Your Name:</label>
                        <input type="text" id="poster_name" name="poster_name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject:</label>
                        <input type="text" id="subject" name="subject" placeholder="Enter the subject" required>
                    </div>
                </div>
                <div class="form-right">
                    <div class="form-group form-content">
                        <label for="content">Content:</label>
                        <textarea id="content" name="content" rows="5" placeholder="Enter your content" required></textarea>
                    </div>
                </div>
                <button type="submit" class="post-button">Post</button>
            </form>

            <div class="forum-posts">
                <h3>All Posts for <?php echo htmlspecialchars($pet_name); ?></h3>
                <?php
                // Example PHP logic to fetch posts for the specific pet
                $sql = "SELECT forum_post_poster, 	forum_post_title, forum_post_content FROM forum_post WHERE forum_post_pet = ?";
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param("s", $pet_name);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="forum-post">';
                        echo '<p><strong>Poster:</strong> ' . htmlspecialchars($row['poster_name']) . '</p>';
                        echo '<p><strong>Subject:</strong> ' . htmlspecialchars($row['subject']) . '</p>';
                        echo '<p>' . nl2br(htmlspecialchars($row['content'])) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No posts yet. Be the first to post about ' . htmlspecialchars($pet_name) . '!</p>';
                }
                ?>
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


