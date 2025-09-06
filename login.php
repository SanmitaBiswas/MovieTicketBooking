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
    <h2>Login</h2>
    <form method="POST" action="loginConnect.php">
        <label>Enter name </label> <br>
        <input type="text" name="a" size="30"><br>
        <label>Enter password </label> <br>
        <input type="password" name="b" size="30"><br>
        <button type="submit">Login</button><br>
        <button type="reset">Reset</button>

    </form>
</body>
</html>
