<?php
include "../server/coon.php";
$LangugeID = $_POST['LanguageID'];

$a = mysqli_query(
    $con,
    "SELECT IFNULL(uspro.ProgressStatus, 1) as TotalProgressStatus ,user.*
    FROM userprogress uspro 
    JOIN users user ON uspro.UserID = user.id     
    WHERE uspro.LangugeID = $LangugeID ORDER BY uspro.ProgressStatus DESC"
);
$f = array();
while ($r = mysqli_fetch_assoc($a)) {
    $f[] = $r;
}
$w = mysqli_query(
    $con,
    "SELECT user.*, SUM(IFNULL(uspro.ProgressStatus, 1)) as TotalProgressStatus
    FROM userprogress uspro
    JOIN users user ON uspro.UserID = user.id
    GROUP BY uspro.UserID
    ORDER BY TotalProgressStatus DESC;
    

    
    
    "
);
$n = array();
while ($p = mysqli_fetch_assoc($w)) {
    $n[] = $p;
}
echo (json_encode(['level_of_progress_languge' => $f, 'level_of_progress_All' => $n]));
mysqli_close($con);
?>