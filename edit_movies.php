<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a movie ID is provided via POST
if (isset($_GET['movieID'])) {
    $movieID = $_GET['movieID'];

    $query = "SELECT * FROM `movies` WHERE `movieID`='" . $movieID  . "'";
    $result = mysqli_query($connection,$query);
  
    while($row = mysqli_fetch_array($result)) {
        $movieID = $row['movieID'];
        $movieName = $row['movieName'];
        $genre = $row['genre'];
        $language = $row['language'];
        $duration = $row['duration'];
        $releseDate = $row['releseDate'];
        $director = $row['director'];
        $price = $row['price'];
        $movie_trailer = $row['movie_trailer'];
        $description = $row['description'];
        $image = $row['image'];
        $banner_image = $row['banner_image'];

    }

    
} else {
    
    echo file_get_contents('modify_movies.php');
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
    <title>Modify Movie Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="add_movies.css">
</head>
<body>

    


    <div class="container">
        <h1 class="welcome-heading">Modify Movie </h1>
        

        <form action="modify_movies.php" method="post" enctype="multipart/form-data">
        <input type="hidden" class="form-control" name="movieID"  value=<?php echo  $movieID; ?>>
            <div class="form-group">
                <input type="text" class="form-control" name="movieName" placeholder="Movie Name:" value=<?php echo $movieName; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="genre" placeholder="Genre:" value=<?php echo $genre; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="language" placeholder="Language:"value=<?php echo  $language; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="duration" placeholder="Duration:"value=<?php echo   $duration; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="releseDate" placeholder="Relese Date:"value=<?php echo  $releseDate; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="director" placeholder="Director:"value=<?php echo $director; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="price" placeholder="Price:"value=<?php echo $price; ?>>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="movie_trailer" placeholder="Movie Trailer Youtube link:"value=<?php echo $movie_trailer; ?>>
            </div>
            <div class="form-group">
            <label> Image</label>
            <?php if($image != null ){?>
                <img src="movieimage/<?php echo $image;?>" alt="" class="movie-box img" width="100" height="auto">
                <?php } ?>
                <input class="form-control" type="file" name="uploadfile" value="" />
             
            </div>

            <div class="form-group">
                <label>Banner Image</label>
                <?php if($image != null ){?>
                <img src="bannerimage/<?php echo $banner_image;?>" alt="" class="movie-box img" width="100" height="auto">
                <?php } ?>
                <input class="form-control" type="file" name="uploadfilebanner" value="" />

            </div>
            <div class="form-group">
            <textarea id="description" name="description" rows="4" cols="50"  class="form-control"  placeholder="Description:"><?php echo  $description; ?></textarea>
            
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