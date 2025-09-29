<?php
session_start();
if (!isset($_SESSION["user"])) {
   header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>User Dashboard</title>
</head>
<body>
    <div class="container">
        <!-- <h1>WELCOME !! </h1> -->
        <a href="logout.php" class="btn btn-warning">Logout</a>
    </div>
    <header>
        <nav class="navbar">
            <a href="index.html" class="logo">
                Cinema<span>plex</span>
            </a>
            <div class="nav-links">
                <a href="index.html" class="nav-link nav-active">
                    Home
                </a>
                <div class="nav-link dropdown">
                    <a href="index2.html" class="nav-link">Movies</a> 

                    <div class="dropdown-content">
                        <a href="#popular">Popular Movies</a>
                        <a href="#movies">Now Showing!</a>
                        <a href="drama.html">Upcoming Movies</a>
                    </div>
                </div>

                <a href="index3.html" class="nav-link">
                    Food/Beverages
                </a>
                <a href="index 4.html" class="nav-link">
                    Offers
                </a>
                <a href="index5.html" class="nav-link">
                    Experience
                </a>
            </div>
            <div class="nav-buttons">
                <a href="#" class="btn book-now">Book Now</a>
                <a href="login.php" class="btn login">Login</a>

            </div>

        </nav>
    </header>
    <!-- end of navbar -->

    <style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        background-image: url(image/bgforlogout.jpg); 
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center center;
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
        padding: 50px;
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
        background-color: rgba(255, 255, 255, 0.8); 
        border-radius: 10px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 30px;
    }

    .welcome-heading {
        font-size: 36px;
        color: #333;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        font-size: 18px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        color: #fff;
        cursor: pointer;
    }

    .btn-warning {
        background-color: #ff8800;
    }

    .btn-warning:hover {
        background-color: #ff6600;
    }
</style>

</body>
</html>