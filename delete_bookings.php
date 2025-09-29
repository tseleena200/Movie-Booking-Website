<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a movie  is provided via POST
if (isset($_GET['bookingID'])) {
    $bookingID = $_GET['bookingID'];

    // Delete the booking from the database
    $query = "DELETE FROM booking WHERE bookingID = $bookingID";

    if (mysqli_query($connection, $query)) {
        echo "Booking deleted successfully.";
        header("Location: http://localhost/movie/view_bookings.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($connection);
    }
} else {
    // If no movie ID is provided, display the deletion form
    echo file_get_contents('delete_bookings.php');
}

// Close the database connection
mysqli_close($connection);
?>