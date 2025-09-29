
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
$query = "SELECT * FROM booking LEFT JOIN users ON users.userID = booking.userID LEFT JOIN movies ON movies.movieID = booking.movieID";
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<h1> View Bookings </h1>";
    echo "<table border='1'>";
    echo "<tr><th>BookingID</th><th>Movie Name</th><th>User Name</th><th>Seat Count</th><th>Seat Total Price</th><th>Actions</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['bookingID']}</td><td>{$row['movieName']}</td><td>{$row['firstName']} {$row['lastName']}</td><td>{$row['ticketCount']}</td><td>{$row['ticket_price']}</td><td> <a href='delete_bookings.php?bookingID={$row['bookingID']}'>Delete Booking</a></td></tr>";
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