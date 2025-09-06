<?php
$aa=$_POST['a'];
$bb=$_POST['b'];
$cc=$_POST['c'];

if($aa==""||$bb==""||$cc==""){
    echo "Please fill all entries<br>";
    echo "<a href='form.php'>Click here to go back</a>";
}
else {
    mysql_connect("localhost","root","");
    mysql_select_db("movies");
    $query="SELECT * FROM user WHERE name='$aa' AND email='$bb'";
    $result=mysql_query($query);
    $count=mysql_num_rows($result);
    if($count==0){
        $query1="INSERT INTO user VALUES ('$aa','$bb','$cc',0)";
        mysql_query($query1);
        echo "Database Updated <br>";
        echo "<a href='form.php'>Click here to go back</a>";
    }
    else{
        echo "User exists<br>";
        echo "<a href='form.php'>Click here to go back</a>";
    }
}
?>