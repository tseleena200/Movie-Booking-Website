<?php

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

   


    <div class="container">
        <h1 class="welcome-heading">Add Movie </h1>
        <?php
        if (isset($_POST["submit"])) {
           $movieName = $_POST["movieName"];
           $genre = $_POST["genre"];
           $language = $_POST["language"];
           $duration = $_POST["duration"];
           $releseDate = $_POST["releseDate"];
           $director = $_POST["director"];
           $price = $_POST["price"];
           $movie_trailer = $_POST["movie_trailer"];
           $description = $_POST["description"];



 
    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "./movieimage/" . $filename;


    
 
    
    if (move_uploaded_file($tempname, $folder)) {
       
    } else {
        echo "<h3>  Failed to upload image!</h3>";
    }

$filenamebanner = $_FILES["uploadfilebanner"]["name"];
$tempnamebanner = $_FILES["uploadfilebanner"]["tmp_name"];
$folderbanner = "./bannerimage/" . $filenamebanner;


if (move_uploaded_file($tempnamebanner, $folderbanner)) {
     echo "<h3>  Image uploaded successfully!</h3>";
} else {
    echo "<h3>  Failed to upload image!</h3>";
}          
          

           $errors = array();
           
           if (empty($movieName) OR empty($genre) OR  empty($language) OR empty($duration) OR empty($releseDate) OR empty($director) OR empty($price) OR empty($movie_trailer) OR empty($description)) {
            array_push($errors,"All fields are required");
           }

           require_once "database.php";
           if (count($errors)>0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql = "INSERT INTO movies (movieName,genre,language,duration,releseDate,director,price,movie_trailer,description,image,banner_image) VALUES ( ?, ?, ?,?, ?, ?,?, ?, ?,?,? )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt,"sssssssssss",$movieName,$genre,$language,$duration,$releseDate,$director,$price,$movie_trailer,$description,$filename,$filenamebanner);
                mysqli_stmt_execute($stmt);
                echo "<div class='alert alert-success'>Movie Added Succesfully</div>";
            }else{
                die("Something went wrong");
            }
           }
          

        }
        ?>

        <form action="add_movies.php" method="post" enctype="multipart/form-data">

            <div class="form-group">
                <input type="text" class="form-control" name="movieName" placeholder="Movie Name:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="genre" placeholder="Genre:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="language" placeholder="Language:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="duration" placeholder="Duration:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="releseDate" placeholder="Relese Date:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="director" placeholder="Director:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="price" placeholder="Price:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="movie_trailer" placeholder="Movie Trailer Youtube link:">
            </div>
            <div class="form-group">
            <label> Image</label>
                <input class="form-control" type="file" name="uploadfile" value="" />
            </div>

            <div class="form-group">
                <label>Banner Image</label>
                <input class="form-control" type="file" name="uploadfilebanner" value="" />

            </div>

            <div class="form-group">
            <textarea id="description" name="description" rows="4" cols="50"  class="form-control"  placeholder="Description:"></textarea>
                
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