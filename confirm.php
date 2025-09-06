<html>
<head>
    <title>Movie Booking</title>
    <link rel="stylesheet" href="styles.css"/>
   
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="form.php">Register</a>
        <a href="profile.php">Profile</a>
    </div>
       
</body>
</html>
<?php
    session_start();

    mysql_connect("localhost","root","");
    mysql_select_db("movies");

    if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
        header("Location: login.php");
    }

    $name = $_SESSION['name'];
    $email = $_SESSION['email'];
    $movie = $_SESSION['selected_movie'];
    $seats = $_POST['seat'];


    // Get movie details
    $query = "SELECT * FROM movie WHERE movName = '$movie'";
    $result = mysql_query($query);

    if (!$result || mysql_num_rows($result) == 0) {
        echo "Movie not found.";
        exit();
    }

    $row = mysql_fetch_assoc($result);
    $time = $row['time'];
    $venue = $row['venue'];
    $availableSeats = (int)$row['seat'];

    
    if ($availableSeats < $seats) {
        echo "Sorry, only $availableSeats seats available for $movie.";
    }

    $newSeatCount = $availableSeats - $seats;
    $updateSeats = "UPDATE movie SET seat = $newSeatCount WHERE movName = '$movie'";
    mysql_query($updateSeats);

    $insertBooking = "INSERT INTO book (name, email, movName, time, seat, venue) VALUES ('$name', '$email', '$movie', '$time', '$seats', '$venue')";
    mysql_query($insertBooking);

    echo "<h2>Booking Confirmed!</h2>";
   
    echo '<br><br><h2><a href=index.php>Back</h2></a>';
?>
