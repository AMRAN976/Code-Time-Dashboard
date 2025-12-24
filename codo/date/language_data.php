<?php

include "../server/coon.php";
$a=mysqli_query($con,"SELECT DISTINCT lang.*
FROM language lang
JOIN categories cat ON lang.LanguageID = cat.LanguageID
JOIN lessons les ON cat.CategoriesID = les.CategoriesID
WHERE cat.CategoriesID IS NOT NULL 
AND les.LessonID IS NOT NULL;
");
$f=array();
while($r=mysqli_fetch_assoc($a))
 {
   $f[]=$r;
 }
echo( json_encode($f));
mysqli_close($con);


?>