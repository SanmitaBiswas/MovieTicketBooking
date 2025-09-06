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
    <?php
        session_start();

        mysql_connect("localhost","root","");
        mysql_select_db("movies");

        if(!isset($_SESSION['name'])){
            header("location:login.php");    
        }
        $name = $_SESSION['name'];
        $email = $_SESSION['email'];

        $query = "SELECT * FROM book WHERE email = '$email'";
        $result = mysql_query($query);
    ?>
    <h2 style="text-align:center;">Your Bookings</h3>

    <table style="border: 1px solid black;  width:60%; padding:20px;margin:50px auto;">
        <tr>
            <th>Movie</th>
            <th>Time</th>
            <th>Seats</th>
            <th>Venue</th>
        </tr>
        <?php
        if (mysql_num_rows($result) > 0) {
            while ($row = mysql_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['movName']) . "</td>";
                echo "<td>" . htmlspecialchars($row['time']) . "</td>";
                echo "<td>" . htmlspecialchars($row['seat']) . "</td>";
                echo "<td>" . htmlspecialchars($row['venue']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No bookings found.</td></tr>";
        }
        ?>
    </table><br><br>
    <div style="text-align: center;">
    <a href="logout.php">LOGOUT</a>
    </div>


    
</body>
</html>