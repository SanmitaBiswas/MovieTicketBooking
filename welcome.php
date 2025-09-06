<?php
session_start();
if(isset($_SESSION['name'])){
    echo 'Welcome to home screen   ';
    echo $_SESSION['name'];
    echo '<a href=logout.php><br><br>LOGOUT</a>';
}else{
    header("location:login.php");
}

?>