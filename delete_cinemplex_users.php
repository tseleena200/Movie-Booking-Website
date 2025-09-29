<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if a movie  is provided via POST
if (isset($_GET['userID'])) {
    $userID = $_GET['userID'];

    // Delete the user from the database
    $query = "DELETE FROM users WHERE userID = $userID";

    if (mysqli_query($connection, $query)) {
        echo "User deleted successfully.";
        header("Location: http://localhost/movie/view_cinemaplex_users.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($connection);
    }
} else {
    // If no movie ID is provided, display the deletion form
    echo file_get_contents('delete_cinemaplex_users.php');
}

// Close the database connection
mysqli_close($connection);
?>