<?php
session_start();
$aa=$_POST['a'];
$bb=$_POST['b'];

if($aa==""||$bb==""){
    echo 'Fill all entries';
    echo "<br><a href=form.php>Click here to go back</a>";
}
else{
    mysql_connect("localhost","root","");
    mysql_select_db("movies");

    $q1="SELECT * FROM user WHERE name='$aa' AND password='$bb'";
    $result=mysql_query($q1);
    $count=mysql_num_rows($result);
    if($count==0){
        echo "User doesn't exists<br>";
        echo "<a href=form.php>Click here to go back</a>";     
    }else{
        $_SESSION['name']=$aa;
        $_SESSION['email']=$bb;
        header("location:index.php");
    }

}
?>