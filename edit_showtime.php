<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}


$queryNowShowing = "SELECT * FROM movies ";
$resultNowShowing = mysqli_query($connection, $queryNowShowing);

if (mysqli_num_rows($resultNowShowing) > 0) {

    while ($rowNowShowing = mysqli_fetch_assoc($resultNowShowing)) {
        $recordNowShowing[] = $rowNowShowing;
    }

} else {
    echo "No user found.";
}


// Check if a Showtime ID is provided via POST
if (isset($_GET['showtimeID'])) {
    $showtimeID = $_GET['showtimeID'];

    $query = "SELECT * FROM `showtimes` WHERE `showtimeID`='" . $showtimeID  . "'";
    $result = mysqli_query($connection,$query);

    $movieID = null;
  
    while($row = mysqli_fetch_array($result)) {
        $movieID = $row['movieID'];
        $showtime = $row['showtime'];

    }
  

} else {
    // If no user ID is provided, display the modification form
    echo file_get_contents('edit_showtimes.php');
}

// Close the database connection
mysqli_close($connection);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Showtime Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="add_movies.css">
</head>
<body>

    


    <div class="container">
        <h1 class="welcome-heading"> Modify Showtimes </h1>
        

        <form action="modify_showtimes.php" method="post" >
        <input type="hidden" class="form-control" name="showtimeID"  value=<?php echo  $showtimeID; ?>>
        <div class="form-group">
                <label>Pick a movie </label> 
        <select id="movie" name="movie" > 
        <?php foreach ( $recordNowShowing  as $rec) {?>
<option value="<?php echo $rec['movieID'];?>" <?php if($rec['movieID'] == $movieID) { ?> selected <?php } ?> ><?php echo $rec['movieName'];?> ($<?php echo $rec['price'];?>)</option>

<?php } ?>

        </select>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="showtime" placeholder="Showtime:" value=<?php echo $showtime; ?>>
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