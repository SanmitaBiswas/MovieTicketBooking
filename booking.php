<!DOCTYPE html>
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
    <h1>Book Your Seat </h1>

    <form method="POST" action="confirm.php">
        <?php
        session_start();
        $aa=$_SESSION['selected_movie'];
        mysql_connect("localhost","root","");
        mysql_select_db("movies");
        $q1="SELECT * FROM movie WHERE movName='$aa'";
        $r1=mysql_query($q1);

        echo '<table style="border: 1px solid black;  width:100%; padding:20px;margin:5px auto;">';
        echo '<tr><th>'."Venue"."</th>";
        echo '<th>'."Day"."</th>";
        echo '<th>'."Time"."</th>";
        echo '<th>'."Seats"."</th>";
        echo '<th>'."Price"."</th>";
        echo '<th>'."Book seats"."</th></tr>";
        
        while($row=mysql_fetch_array($r1)){
            echo '<tr>';
                echo '<td>'.$row[3].'</td>';
                echo '<td>'.$row[5].'</td>';
                echo '<td>'.$row[2].'</td>';
                echo '<td>'.$row[4].'</td>';
                echo '<td>'.$row[0].'</td>';
                echo '<td><input type="text" name="seat" size=5 style="width:70%; margin:5px auto;" required></td>';
            echo '</tr>';
        }
        echo '</table>';
        ?>
        <br>
        <button type="submit">Confirm Booking</button>
    </form>
</body>
</html>
