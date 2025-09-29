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
$query = "SELECT * FROM movies";
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) > 0) {


    while ($row = mysqli_fetch_assoc($result)) {
        $record[] = $row;
    }

} else {
    echo "No user found.";
}
// Retrieve all now showing movies  from the database
$date =date('Y-m-d');
$queryNowShowing = "SELECT * FROM movies WHERE releseDate <= '$date'";
$resultNowShowing = mysqli_query($connection, $queryNowShowing);

if (mysqli_num_rows($resultNowShowing) > 0) {

    while ($rowNowShowing = mysqli_fetch_assoc($resultNowShowing)) {
        $recordNowShowing[] = $rowNowShowing;
    }

} else {
    echo "No user found.";
}
// Retrieve all upcomig  movies  from the database
$date =date('Y-m-d');
$queryUpComing = "SELECT * FROM movies WHERE releseDate > '$date'";
$resultUpComing = mysqli_query($connection, $queryUpComing);

if (mysqli_num_rows($resultUpComing) > 0) {

    while ($rowUpComing = mysqli_fetch_assoc($resultUpComing)) {
        $recordUpComing[] = $rowUpComing;
    }

} else {
    echo "No user found.";
}


// Close the database connection
mysqli_close($connection);
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Website</title>
    <!-- css link -->
    <link rel="stylesheet" href="style2.css">
    <!-- 
    link to swiper css -->
    <link rel="stylesheet" href="cdn.jsdelivr.net_npm_swiper@10.3.0_swiper-bundle.min.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


    <!-- 
    fav icon -->
    <link rel="shortcut icon" href="images/fav-icon.png" type="image/x-icon">

    <!-- 
    box icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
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

    <!-- Home section -->
    <section class="home container" id="home">
        <!-- Home image -->
        <img src="image/bg.jpg" alt="" class="home-img">
        <!-- Home text -->
        <div class="home-text">
            <p>Releasing 10th December</p>
            <a href="https://www.youtube.com/watch?v=V6wWKNij_1M&ab_channel=A24" class="watch-btn">
                <i class='bx bx-right-arrow'></i>
                <span>Watch the trailer</span>
            </a>
        </div>
    </section>
    <!-- Home end  -->
    <!--  Popular Movies -->
    <section class="popular container " id="popular">
        <div class="heading">
            <h2 class="heading-title"> popular Movies</h2>
            <!-- swiper buttons -->
            <div class="swiper-btn">
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>

            </div>
        </div>
        <!-- content -->
        <div class="popular-content swiper">
            <div class="swiper-wrapper">
                <!-- Movies box 1 -->
                <?php foreach($record as $rec){?>
                <div class="swiper-slide">
                    <div class="movie-box" onmouseover="showBookNow(this)" onmouseout="hideBookNow(this)">

                        <img src="movieimage/<?php echo $rec['image'];?>" alt="" class="movie-box img">
                        <div class="box-text">
                            <h2 class="movie-title"><?php echo $rec['movieName'];?></h2>
                            <span class="movie-type"><?php echo $rec['genre'];?></span>
                     
                            <a href="play-page.php?movieID=<?php echo $rec['movieID'];?>" class="watch-btn play-btn">
                                <i class='bx bx-right-arrow'></i>
                            </a>
                            <?php if (isset($_SESSION['userID'])) { ?>
                                <a href="moviebooking.php" class="book-now-link" style="display: none;">Book Now</a>
                    
 <?php }  ?>
 
                            <div class="movie-card-details">
                                <div class="left">
                                    <p class="name"><?php echo $rec['movieName'];?></p>
                                    <div class="date_quality">
                                        <p class="quality">HD</p>
                                        <p class="date"><?php echo $rec['releseDate'];?></p>
                                    </div>
                                    <p class="category"><?php echo $rec['genre'];?></p>
                                    <div class="info">
                                        <div class="time">
                                            <i class="fa-regular fa-clock"></i>
                                            <p><?php echo $rec['duration'];?></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="right">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <!-- End of provided movie card details HTML -->
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
    </section>
    <!--  Popular movies end -->


    <!-- currently showing movies section -->
    <section class="movies container" id="movies">
        <!-- heading -->
        <div class="heading">
            <h2 class="heading-title"> Now showing Movies</h2>
        </div>
        <!-- currently showing movies  content -->
        <div class="movies-content">
        <?php foreach($recordNowShowing as $recNowShowing){?>
            <!-- movie box 1 -->
            <div class="movie-box" onmouseover="showBookNow(this)" onmouseout="hideBookNow(this)">
            <img src="movieimage/<?php echo $recNowShowing['image'];?>" alt="" class="movie-box img">
                <div class="box-text">
                    <h2 class="movie-title"><?php echo $recNowShowing['movieName'];?></h2>
                    <span class="movie-type"><?php echo $recNowShowing['genre'];?> </span>
                    <a href="play-page.php?movieID=<?php echo $recNowShowing['movieID'];?>" class="watch-btn play-btn">
                                <i class='bx bx-right-arrow'></i>
                            </a>
                            <?php if (isset($_SESSION['userID'])) { ?>
                                <a href="moviebooking.php" class="book-now-link" style="display: none;">Book Now</a>
                    
 <?php }  ?>
 
                    <!-- start of movie card details -->
                    <div class="movie-card-details">
                        <div class="left">
                            <p class="name"><?php echo $recNowShowing['movieName'];?></p>
                            <div class="date_quality">
                                <p class="quality">HD</p>
                                <p class="date"><?php echo $recNowShowing['releseDate'];?></p>
                            </div>
                            <p class="category"><?php echo $recNowShowing['genre'];?></p>
                            <div class="info">
                                <div class="time">
                                    <i class="fa-regular fa-clock"></i>
                                    <p><?php echo $recNowShowing['duration'];?></p>
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <i class="fa-solid fa-play"></i>
                        </div>
                    </div>
                    <!-- End of movie card details -->
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
    <!--  end of currently shwoing movies -->


    <!-- 
  upcoming movies start -->
    <section class="movies container" id="upcoming">
        <!-- heading -->
        <div class="heading">
            <h2 class="heading-title"> Upcoming Movies !</h2>
        </div>
        <!-- upcoming showing movies  content -->
        <div class="movies-content">
        <?php if(!empty($recordUpComing)) {?>
        <?php foreach($recordUpComing as $recUpComing){?>
            <!-- movie box 1 -->
            <div class="movie-box" onmouseover="showBookNow(this)" onmouseout="hideBookNow(this)">
            <img src="movieimage/<?php echo $recUpComing['image'];?>" alt="" class="movie-box img">
                <div class="box-text">
                    <h2 class="movie-title"><?php echo $recUpComing['movieName'];?></h2>
                    <span class="movie-type"> <?php echo $recUpComing['genre'];?> </span>
                    <a href="play-page.php?movieID=<?php echo $recUpComing['movieID'];?>" class="watch-btn play-btn">
                                <i class='bx bx-right-arrow'></i>
                            </a>
                    <!-- <a href="moviebooking.php" class="book-now-link" style="display: none;">Book Now</a> -->
                    <!-- start of custom movie card details -->
                    <div class="custom-movie-card-details">
                        <div class="left">
                            <p class="name"><b><?php echo $recUpComing['movieName'];?></b></p>
                            <div class="custom-release-date">
                                <p class="date">Release Date:<?php echo $recUpComing['releseDate'];?></p>
                            </div>
                        </div>
                    </div>
                    <!-- End of custom movie card details -->
                </div>
            </div>
            <?php } ?>
            <?php } ?>
        </div>
    </section>
    <!-- 
  upcoming movies end -->
  
        <!-- copyright -->
        <div class="copyright">
            <p> Copyright 2023 </p>
        </div>
<!-- 
start of footer  -->
<footer class="footer">
  	 <div class="container2">
  	 	<div class="row">
  	 		<div class="footer-col">
  	 			<h4>Opening Hours</h4>
  	 			<ul>
  	 				<li><a href="#">Monday-Friday:<br> 08:00-22:00</a></li>
  	 				<li><a href="#">Tuesday 4PM:<br> Till Mid Night</a></li>
  	 				<li><a href="#">Saturday: <br>10:00-16:00</a></li>
                      
  	 				
  	 			</ul>
  	 		</div>
               <div class="footer-col">
                <h4>Main</h4>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="movie.php">Movies</a></li>
                    <li><a href="foodbar.php">Food/Beverages</a></li>
                    <li><a href="offer.php">Offers</a></li>
                    <li><a href="experience.php">Experience</a></li>
                </ul>
            </div>
  	 		<div class="footer-col">
  	 			<h4>Contact Info</h4>
  	 			<ul>
  	 				<li><a href="#">+1 (062) 109-9222</a></li>
  	 				<li><a href="#">cinemaplex@gmail.com</a></li>
  	 				<li><a href="#"> City Centre, <br> 137 Sir James Pieris Mawatha, Colombo </a></li>
  	 			
  	 			
  	 			</ul>
  	 		</div>
  	 		
            
  	 		<div class="footer-col">
  	 			<h4>follow us</h4>
  	 			<div class="social-links">
  	 				<a href="https://www.facebook.com/voxcinemas/"><i class="fab fa-facebook-f"></i></a>
  	 				<a href="https://twitter.com/voxcinemas?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor"><i class="fab fa-twitter"></i></a>
  	 				<a href="https://www.instagram.com/voxcinemas/"><i class="fab fa-instagram"></i></a>
  	 				<a href="https://www.linkedin.com/company/cinema-vox"><i class="fab fa-linkedin-in"></i></a>
  	 			</div>
  	 		</div>
  	 	</div>
  	 </div>
  </footer> 
  <!-- end of footer -->
 



        <!-- link to swiper js -->
        <script src="cdn.jsdelivr.net_npm_swiper@10.3.0_swiper-bundle.min.js"></script>
        <!-- js link -->
        <script src="script2.js"></script>

</body>

</html>