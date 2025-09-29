<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a showtime ID is provided via POST
if (isset($_POST['showtimeID'])) {
    $showtimeID = $_POST['showtimeID'];

    // Retrieve Showtime data from the form
    $movieID = $_POST['movie'];
    $showtime = $_POST['showtime'];
        
    // Update showtime data in the database
    $query = "UPDATE showtimes SET movieID = '$movieID', showtime = '$showtime' WHERE showtimeID = $showtimeID";

    if (mysqli_query($connection, $query)) {
        echo "Showtime updated successfully.";
        header("Location: http://localhost/movie/view_showtimes.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($connection);
    }
} else {
    // If no showtime ID is provided, display the modification form
    echo file_get_contents('modify_showtimes.php');
}

// Close the database connection
mysqli_close($connection);
?>
