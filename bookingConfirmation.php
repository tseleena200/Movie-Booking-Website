<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Conformation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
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

    <style>
<style>
body {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: #f5f5f5;
  margin: 0;
  font-family: Arial, sans-serif;
}

.container {
  max-width: 400px;
  margin: 0 auto;
  padding: 20px;
  margin-top:10rem;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  background-color: #fff;
  border: 2px solid #ccc;
  border-radius: 10px;
  text-align: center;
}

#invoice-POS {
  background-color: #fff;
  padding: 20px;
}

#top {
  margin-bottom: 20px;
}

.info h2 {
  font-size: 26px;
  color: #333;
  margin: 0;
}

#legalcopy p {
  font-size: 15px;
  color: #000;
  margin: 0;
}

</style>



       <div class="container">
    <div id="invoice-POS">
    
    <center id="top">
      
      <div class="info"> 
        <h2>Cinema Plex</h2>
      </div>
    </center>
    
    
    
    <div id="bot">
					<div id="legalcopy">
						<p class="legal"><strong>Thank you for your Booking!</strong>  We look forward to seeing you at the cinema. Enjoy the show!
						</p>
					</div>

				</div>
  </div>
</div>
    
</body>
</html>