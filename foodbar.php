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
    <link rel="stylesheet" href="style 3.css">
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
    <!-- banner section -->
    <section class="banner">
        <img src="image/foodbanner.jpg" alt="Banner Image">
        <div class="banner-content">
            <h1>Welcome to our Movie Snack Bar!</h1>
            <p>Enjoy your favorite movies with our delicious snacks.</p>
        </div>
    </section>
    <!-- end of banner section -->
    
      <!-- food section start  -->
      <section class="menu" id="menu">
        <h1 class="heading">our <span> menu </span></h1>
        <div class="box-container">

            <div class="box">
                <img src="image/food1.jpg" alt="">
                <h3>Chicken Nuggets</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>

            <div class="box">
                <img src="image/food2.jpg" alt="">
                <h3>Crispy Chicken Burger</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>

            <div class="box">
                <img src="image/food3.jpg" alt="">
                <h3>Large French Fries</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>

            <div class="box">
                <img src="image/food4.jpg" alt="">
                <h3>Chocolate Crepe</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food5.jpg" alt="">
                <h3> Chicken Samosa</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn">Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food6.jpg" alt="">
                <h3>Salted Edamame</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food7.jpg" alt="">
                <h3>2 Chicken Hot Dogs</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food8.jpg" alt="">
                <h3>Desired flavor for corn</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food9.jpg" alt="">
                <h3>Bluebbery Slushie</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food10.jpg" alt="">
                <h3>Nachos and Cheese</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food11.jpg" alt="">
                <h3>Coca-Cola or Coke Zero</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>
            <div class="box">
                <img src="image/food12.jpg" alt="">
                <h3>Caramel Popcorn</h3>
                <div class="price">$10.95<span>20.99</span></div>
                <a href="#" class="btn"> Explore Food</a>
            </div>

        </div>
    </section>
    <!-- food  section end  -->

<!---team--->
<section class="team" id="team">
    <div class="center-text">
        <h3>Team</h3>
        <h2>Our Experience Chefs</h2>
    </div>

    <div class="team-content">
        <div class="row2">
            <div class="team-img">
                <img src="image/team1.jpg">
            </div>
            <h4>Mark Anthony</h4>
            <p>Executive Chef</p>
            <div class="team-icon">
                <a href="#"><i class='bx bxl-facebook' ></i></a>
                <a href="#"><i class='bx bxl-twitter' ></i></a>
                <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
            </div>
        </div>

        <div class="row2">
            <div class="team-img">
                <img src="image/team2.jpg">
            </div>
            <h4>Mark Anthony</h4>
            <p>Executive Chef</p>
            <div class="team-icon">
                <a href="#"><i class='bx bxl-facebook' ></i></a>
                <a href="#"><i class='bx bxl-twitter' ></i></a>
                <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
            </div>
        </div>

        <div class="row2">
            <div class="team-img">
                <img src="image/team1.jpg">
            </div>
            <h4>Mark Anthony</h4>
            <p>Executive Chef</p>
            <div class="team-icon">
                <a href="#"><i class='bx bxl-facebook' ></i></a>
                <a href="#"><i class='bx bxl-twitter' ></i></a>
                <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
            </div>
        </div>


        <div class="row2">
            <div class="team-img">
                <img src="image/team2.jpg">
            </div>
            <h4>Mark Anthony</h4>
            <p>Executive Chef</p>
            <div class="team-icon">
                <a href="#"><i class='bx bxl-facebook' ></i></a>
                <a href="#"><i class='bx bxl-twitter' ></i></a>
                <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
            </div>
        </div>

    </div>
</section>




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
 
 
    <!-- js link -->
    <script src="script.js"></script>
</body>
</html>