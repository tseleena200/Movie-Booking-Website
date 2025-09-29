<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a movie ID is provided via POST
if (isset($_POST['movieID'])) {
    $movieID = $_POST['movieID'];

    // Retrieve movie data from the form
    $movieID = $_POST['movieID'];
    $movieName = $_POST['movieName'];
    $genre = $_POST['genre'];
    $language = $_POST['language'];
    $duration = $_POST['duration'];
    $releseDate = $_POST['releseDate'];
    $director =$_POST['director'];
    $price =$_POST['price'];
    $movie_trailer = $_POST['movie_trailer'];
    $description =$_POST['description'];


    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "./movieimage/" . $filename;

//  var_dump($filename);die();
    
 
  
    if (move_uploaded_file($tempname, $folder)) {
        
    } else {
        echo "<h3>  Failed to upload image!</h3>";
    }
// }
$filenamebanner = $_FILES["uploadfilebanner"]["name"];
$tempnamebanner = $_FILES["uploadfilebanner"]["tmp_name"];
$folderbanner = "./bannerimage/" . $filenamebanner;

//  var_dump($filename);die();



if (move_uploaded_file($tempnamebanner, $folderbanner)) {
     echo "<h3>  Image uploaded successfully!</h3>";
} else {
    echo "<h3>  Failed to upload image!</h3>";
}          


    // Update movie data in the database
    $query = "UPDATE movies SET movieName = '$movieName', genre = '$genre', language = '$language',  duration = '$duration', releseDate = '$releseDate', director = '$director', price = '$price',  movie_trailer = '$movie_trailer', description = '$description', image = '$filename',banner_image = '$filenamebanner' WHERE movieID = $movieID";

    if (mysqli_query($connection, $query)) {
        echo "Movie updated successfully.";
        header("Location: http://localhost/movie/view_movies.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($connection);
    }
} else {
    // If no movie ID is provided, display the modification form
    echo file_get_contents('modify_movies.php');
}

// Close the database connection
mysqli_close($connection);
?>
