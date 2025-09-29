
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="view_cinemaplex_users.css">
   
</head>
<body>



<?php
// Establish a MySQL connection
$connection = mysqli_connect("localhost", "root", "", "cinemaplex");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve all users from the database
$query = "SELECT * FROM users";
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<h1> View Cinema-Plex Users List</h1>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Contact</th><th>Gender</th><th>Actions</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['userID']}</td><td>{$row['firstName']}</td><td>{$row['lastName']}</td><td>{$row['email']}</td><td>{$row['contact']}</td><td>{$row['gender']}</td><td> <a href='delete_cinemplex_users.php?userID={$row['userID']}'>Delete User</a></td></tr>";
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