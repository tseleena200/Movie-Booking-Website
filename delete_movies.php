<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a movie  is provided via POST
if (isset($_GET['movieID'])) {
    $movieID = $_GET['movieID'];

    // Delete the movie from the database
    $query = "DELETE FROM movies WHERE movieID = $movieID";

    if (mysqli_query($connection, $query)) {
        echo "Movie deleted successfully.";
        header("Location: http://localhost/movie/view_movies.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($connection);
    }
} else {
    // If no movie ID is provided, display the deletion form
    echo file_get_contents('delete_movies.php');
}

// Close the database connection
mysqli_close($connection);
?>