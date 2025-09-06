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
    <div class="content">
        <h1>Book Your Movie</h1>
    <form action="bookCheck.php" method="POST">
        <label for="movie">Select a movie:</label>
        <select name="movie" id="movie" required>
            <option value="" disabled selected>-- Choose Movie --</option>
            <option>Inception</option>
            <option>Barbie</option>
            <option>Oppenheimer</option>
            <option>Avengers: Endgame</option>
            <option>Spider-Man: No Way Home</option>
            <option>Frozen II</option>
            <option>Interstellar</option>
        </select>
        <br>
        <button type="submit">Book Now</button>
    </form>
</body>
</html>
