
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
$query = "SELECT * FROM movies";
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<h1> View Movies </h1>";
    echo "<table border='1'>";
    echo "<tr><th>MovieID</th><th>Movie Name</th><th>Genre</th><th>language</th><th>Duration</th><th>Relese Date</th><th>Director</th><th>Price</th><th>Movie Trailer</th><th>Description</th><th>Actions</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['movieID']}</td><td>{$row['movieName']}</td><td>{$row['genre']}</td><td>{$row['language']}</td><td>{$row['duration']}</td><td>{$row['releseDate']}</td><td>{$row['director']}</td><td>{$row['price']}</td><td>{$row['movie_trailer']}</td><td>{$row['description']}</td><td><a href='edit_movies.php?movieID={$row['movieID']}'>Modify Movies</a> <a href='delete_movies.php?movieID={$row['movieID']}'>Delete Movies</a></td></tr>";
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