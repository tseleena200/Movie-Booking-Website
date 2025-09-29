<?php
session_start();

// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
        if (isset($_POST["submit"])) {
            // var_dump($_POST);die();
            $movieName = explode("(", $_POST["movieName"]);
           $movie = $movieName[0];

           $queryMovie = "SELECT * FROM movies WHERE movieName = '$movie'";
        //    var_dump($queryMovie);die();
$resultMovie = mysqli_query($connection, $queryMovie);


    $recordMovie=null;
    while ($rowMovie = mysqli_fetch_assoc($resultMovie)) {
        // var_dump($queryMovie);die();
        $recordMovie = $rowMovie;
    }
    // var_dump($recordMovie);die();




           $userID = $_SESSION["userID"];
           $ticketCount = $_POST["ticketCount"];
           $ticketPrice = $_POST["ticketPrice"];
           $seatID = $_POST["ticketCount"];
           $movieID =  $recordMovie["movieID"];

           $_SESSION["movieName"] = $movie;
           $_SESSION["ticketCount"] = $ticketCount;
           $_SESSION["ticketPrice"] = $ticketPrice;

           
          

           $errors = array();
           
           if (empty($movie) OR empty($userID) OR  empty($ticketCount) OR empty($ticketPrice) ) {
            array_push($errors,"All fields are required");
           }

           require_once "database.php";
           if (count($errors)>0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql = "INSERT INTO booking (userID,movieID,seatID,ticketCount,ticket_price) VALUES ( ?, ?, ?,?, ? )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt,"sssss",$userID,$movieID,$seatID,$ticketCount, $ticketPrice);
                mysqli_stmt_execute($stmt);
                echo "<div class='alert alert-success'>Booking Added Succesfully</div>";
                header("Location: http://localhost/movie/bookingConfirmation.php");
            }else{
                die("Something went wrong");
            }
           }
          

        }
        // Close the database connection
mysqli_close($connection);
        ?>