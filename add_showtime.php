<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="add_movies.css">
</head>
<body>



<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$date =date('Y-m-d');
$queryNowShowing = "SELECT * FROM movies ";
$resultNowShowing = mysqli_query($connection, $queryNowShowing);

if (mysqli_num_rows($resultNowShowing) > 0) {

    while ($rowNowShowing = mysqli_fetch_assoc($resultNowShowing)) {
        $recordNowShowing[] = $rowNowShowing;
    }

} else {
    echo "No user found.";
}


if (isset($_POST["submit"])) {
    $movie = $_POST["movie"];
    $showtime = $_POST["showtime"];      
   

    $errors = array();
    
    if (empty($movie) OR empty($showtime) ) {
     array_push($errors,"All fields are required");
    }

    require_once "database.php";
    if (count($errors)>0) {
     foreach ($errors as  $error) {
         echo "<div class='alert alert-danger'>$error</div>";
     }
    }else{
     
     $sql = "INSERT INTO showtimes (movieID,showtime) VALUES ( ?, ? )";
     $stmt = mysqli_stmt_init($conn);
     $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
     if ($prepareStmt) {
         mysqli_stmt_bind_param($stmt,"ss",$movie,$showtime);
         mysqli_stmt_execute($stmt);
         echo "<div class='alert alert-success'>Showtime Added Succesfully</div>";
     }else{
         die("Something went wrong");
     }
    }
   

 }

// Close the database connection
mysqli_close($connection);
?>
   


    <div class="container">
        <h1 class="welcome-heading">Add showtimes </h1>
       

        <form action="add_showtime.php" method="post" >

            <div class="form-group">
                <label>Pick a movie </label> 
        <select id="movie" name="movie" > 
        <?php foreach( $recordNowShowing  as $rec){?>
<option value="<?php echo $rec['movieID'];?>"><?php echo $rec['movieName'];?> ($<?php echo $rec['price'];?>)</option>

<?php } ?>

        </select>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="showtime" placeholder="Showtime:">
            </div>
           
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Submit" name="submit">
            </div>
        </form>
        <div>
        
      </div>
    </div>
</body>
</html>