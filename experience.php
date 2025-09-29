<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- css link -->
    <link rel="stylesheet" href="style5.css">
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
    <!-- experience section -->
    <div class="experiences-row">
        <div class="experience">
            <img src="image/Dolby.jpg" alt="Dolby" class="experience-image">
            <h2 class="experience-title">Dolby</h2>
            <p class="experience-text">Immerse yourself in Dolby's exceptional audio experience.</p>
            <a href="https://www.dolby.com/movies-tv/cinema/#gref" class="explore-button">Explore More</a>
        </div>
        <div class="experience">
            <img src="image/platinum.jpg" alt="Platinum Suites" class="experience-image">
            <h2 class="experience-title">Platinum Suites</h2>
            <p class="experience-text">Enjoy the luxury and comfort of our Platinum Suites.</p>
            <a href="    play-page/Platinum Suites _ Reel Cinemas.mp4"  class="explore-button">Explore More</a>
        </div>
        <div class="experience">
            <img src="image/kids.jpg" alt="Kids" class="experience-image">
            <h2 class="experience-title">Kids</h2>
            <p class="experience-text">Entertainment tailored for our young movie enthusiasts.</p>
            <a href="#" class="explore-button">Explore More</a>
        </div>
    </div>
    <!-- end of experience section -->
    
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
 
</body>

</html>