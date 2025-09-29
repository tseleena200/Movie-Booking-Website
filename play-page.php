<?php
session_start();
?>
<!DOCTYPE html>
<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve all movies from the database

$movieID = $_GET['movieID'];
$query = "SELECT * FROM movies WHERE movieID = $movieID";

$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) > 0) {

$record=null;
    while ($row = mysqli_fetch_assoc($result)) {
        $record[] = $row;
    }

} else {
    echo "No user found.";
}

?>
<?php foreach($record as $rec){?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $rec['movieName'];?></title>
    <!-- css link -->
    <link rel="stylesheet" href="style2.css">
<!-- 
    fav icon -->
    <link rel="shortcut icon" href="images/fav-icon.png" type="image/x-icon">

<!-- 
    box icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
   <!-- start of navbar -->
   <header>
        <nav class="navbar">
            <a href="home.php" class="logo">
                Cinema<span>plex</span>
            </a>
            <div class="nav-links">
                <a href="home.php" class="nav-link nav-active">
                    Home
                </a>
                <div class="nav-link dropdown">
                    <a href="movie.php" class="nav-link">Movies</a> 

                    <div class="dropdown-content">
                        <a href="#popular">Popular Movies</a>
                        <a href="#movies">Now Showing!</a>
                        <a href="#upcoming">Upcoming Movies</a>
                    </div>
                </div>
                <a href="foodbar.php" class="nav-link">
                    Food/Beverages
                </a>
                <a href="offer.php" class="nav-link">
                    Offers
                </a>
                <a href="experience.php" class="nav-link">
                    Experience
                </a>
            </div>
            <div class="nav-buttons">
               
            
                <?php if (isset($_SESSION['userID'])) { ?>
                    <a href="moviebooking.php" class="btn book-now">Book Now</a>
                    <a href="logout.php" class="btn btn-warning">Logout</a>
                    
 <?php } else { ?>
    <a href="login.php" class="btn login">Login</a>
    <?php } ?>
              
            </div>
        </nav>
    </header>
    <!-- end of navbar -->
    <!-- play movie container -->
<div class="play-container container">
    <img src="bannerimage/<?php echo $rec['banner_image'];?>" class="play-img">
<!-- play Text -->
<div class="play-text">
    <h2><?php echo $rec['movieName'];?></h2>
    <!-- ratings -->
    <div class="rating">
        <i class='bx bxs-star'></i>
        <i class='bx bxs-star'></i>
        <i class='bx bxs-star'></i>
        <i class='bx bxs-star'></i>
        <i class='bx bxs-star-half' ></i>
    </div>
    <!-- tags -->
    <div class="tags">
        <span> <?php echo $rec['genre'];?></span>
        
        <span>4K</span>
    </div>
    <!-- trailer btn -->
    <a href="" class="watch-btn">
        <i class='bx bx-right-arrow' ></i>
        <span>Watch the trailer<br><?php echo $rec['duration'];?></span>
    </a>
</div>
<!-- play btn -->
<i class='bx bx-right-arrow play-movie' ></i>
<!-- video container -->
<div class="video-container">
<!-- video box -->
<div class="video-box">
    <video  id="myvideo" src="<?php echo $rec['movie_trailer'];?>" controls></video>
    <!-- close video icon -->
    <i class='bx bx-x close-video' ></i>
</div>

</div>


</div>
<!-- about -->
<div class="about-movie container">
    <h2><?php echo $rec['movieName'];?></h2>
    <p><?php echo $rec['description'];?></p>

</div>



  <!-- copyright -->
  <div class="copyright">
    <p>All Rights Reserved !</p>
  </div>


<!-- link swiper files -->
<script src="cdn.jsdelivr.net_npm_swiper@10.3.0_swiper-bundle.min.js"></script>


    <!-- js link -->
    <script src="script2.js"></script>
    
</body>
</html>
<?php } ?>

