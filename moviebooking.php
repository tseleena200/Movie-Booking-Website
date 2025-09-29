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

// Close the database connection
mysqli_close($connection);
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie seat booking </title>
    <link rel="stylesheet" href="moviebooking.css">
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
              <a href="moviebooking.php" class="btn book-now">Book Now</a>
          
              <?php if (isset($_SESSION['userID'])) { ?>
                  <a href="logout.php" class="btn btn-warning">Logout</a>
                  
<?php } else { ?>
  <a href="login.php" class="btn login">Login</a>
  <?php } ?>
            
          </div>
      </nav>
  </header>
    <form action="storeMovieBooking.php" method="post">
    <div class="movie-container">
        <label>Pick a movie </label> 
        <select id="movie" name="movie" onchange="myFunction()"> 
        <?php foreach( $recordNowShowing  as $rec){?>
<option value="<?php echo $rec['price'];?>"><?php echo $rec['movieName'];?> ($<?php echo $rec['price'];?>)</option>

<?php } ?>

        </select>
    </div>
    <ul class="showcase">
        <li>
            <div class="seat"></div>
            <small>N/A</small>
        </li>
        <li>
            <div class="seat selected"></div>
            <small>Selected</small>
        </li>
        <li>
            <div class="seat occupied"></div>
            <small>Occupied</small>
        </li>
    </ul>
    <div class="container">
    <div class="screen"></div>
    <div class="seating-layout">
        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <div class="row">
                <div class="row-number"> <?php echo $i; ?></div>
                <?php for ($j = 1; $j <= 10; $j++) { ?>
                    
                    <?php if(($i == 2 && $j == 8 ) ||($i == 2 && $j == 7 ) ||($i == 2 && $j == 6 ) ){  ?> 
                        <div class="seat occupied"><?php echo $j; ?></div>
                    <?php } else{ ?>
                        <div class="seat"><?php echo $j; ?></div>
                        <?php } ?>
                    
                    
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>


    <p class="text">
        You have selected <span id="count"> 0 </span> seats for a price of $ <span id="total">0</span>
    </p>
    <input type="hidden" id="ticketCount" name="ticketCount">
    <input type="hidden" id="ticketPrice" name="ticketPrice">
    <input type="hidden" id="movieName" name="movieName">
    <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Submit" name="submit">
            </div>
                </form>
    <script src="moviebooking.js"></script>
    



    
</body>
</html>