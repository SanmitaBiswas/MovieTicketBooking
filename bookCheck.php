<?php
session_start();

if (isset($_SESSION['name'])) {
    $_SESSION['selected_movie'] = $_POST['movie'];
    header("Location: booking.php");
} else {
    header("Location: login.php");
    exit();
}
?>
