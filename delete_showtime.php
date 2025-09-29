<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a showtime  is provided via POST
if (isset($_GET['showtimeID'])) {
    $showtimeID = $_GET['showtimeID'];

    // Delete the showtime from the database
    $query = "DELETE FROM showtimes WHERE showtimeID = $showtimeID";

    if (mysqli_query($connection, $query)) {
        echo "Showtime deleted successfully.";
        header("Location: http://localhost/movie/view_showtimes.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($connection);
    }
} else {
    // If no showtimeID is provided, display the deletion form
    echo file_get_contents('delete_showtimes.php');
}

// Close the database connection
mysqli_close($connection);
?>