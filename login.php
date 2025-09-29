<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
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
                    <a href="movie.php" class="nav-link">Movies</a> <!-- Add the href attribute here -->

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
           <!-- start of styling  of  login  -->

    <style>
body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background: #000;
    font-family: 'Roboto', sans-serif; 
}

.container {
    max-width: 400px; 
    margin: 0 auto;
    padding: 30px;
    box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
    background-color: #fff;
    border: 3px solid   #cd8c38;; 
    border-radius: 10px; 
}

.form-group {
    margin-bottom: 20px;
}

.welcome-heading {
    font-size: 36px;
    color: #000;
    margin-bottom: 20px;
    font-weight: bold;
    vertical-align: middle;
    text-align: center;
    
}


.form-btn{
    text-align: center;
}
.Not-registered {
     text-align: center; 
     margin-top: 20px;
        }

.Not-registered a{
    color: #008cba; 
        }
    </style>
       <!-- end of the login -->

    <div class="container">
    <h1 class="welcome-heading"> Login </h1>
        <?php
        if (isset($_POST["login"])) {
           $email = $_POST["email"];
           $password = $_POST["password"];
            require_once "database.php";
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user) {
                if (password_verify($password, $user["password"])) {
                    // session_start();
                    $_SESSION["user"] = "yes";
                    // var_dump($user["userID"]);die();
                    $_SESSION["userID"] = $user["userID"];
                    // var_dump($_SESSION['userID']);die();
                    header("Location:movie.php");
                    die();
                }else{
                    echo "<div class='alert alert-danger'>Password does not match</div>";
                }
            }else{
                echo "<div class='alert alert-danger'>Email does not match</div>";
            }
        }
        ?>
      <form action="login.php" method="post">
        <div class="form-group">
            <input type="email" placeholder="Enter Email:" name="email" class="form-control">
        </div>
        <div class="form-group">
            <input type="password" placeholder="Enter Password:" name="password" class="form-control">
        </div>
        <div class="form-btn">
            <input type="submit" value="Login" name="login" class="btn btn-primary">
        </div>
      </form>
     <div  class="Not-registered">
        <p>Not registered yet <a href="registration.php">Register Here</a></p>
    </div>
    </div>
</body>
</html>