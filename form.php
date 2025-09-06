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
    <h2>Register</h2>
    <form method="POST" action="connect.php">
        <label>Enter name</label> <br>
        <input type="text" name="a"><br>
        <label>Enter email</label> <br>
        <input type="email" name="b" ><br>
        <label>Enter password</label> <br>
        <input type="password" name="c"><br>
        <button type="submit">Submit</button><br>
        <button type="reset">Reset</button>
    </form>
</body>
</html>