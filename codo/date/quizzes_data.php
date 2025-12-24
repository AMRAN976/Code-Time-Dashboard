<?php

include "../server/coon.php";
    $LessonID = $_POST['LessonID'];

    
    $a=mysqli_query($con,
    "SELECT * from quizzes  WHERE LessonID='$LessonID'");
    $f=array();
    while($r=mysqli_fetch_assoc($a))
    {
           $f[]=$r;
    }

echo( json_encode($f));

mysqli_close($con);

?>