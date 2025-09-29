
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="view_movies.css">

</head>
<body>

<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve all users from the database
$query = "SELECT * FROM showtimes LEFT JOIN movies ON movies.movieID = showtimes.movieID" ;
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<h1> View Showtimes </h1>";
    echo "<table border='1'>";
    echo "<tr><th>showtimeID</th><th>Movie Name</th><th>Showtime</th><th>Actions</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['showtimeID']}</td><td>{$row['movieName']}</td><td>{$row['showtime']}</td><td><a href='edit_showtime.php?showtimeID={$row['showtimeID']}'>Modify Showtimes</a> <a href='delete_showtime.php?showtimeID={$row['showtimeID']}'>Delete Showtimes</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No user found.";
}

// Close the database connection
mysqli_close($connection);
?>
</body>
</html>