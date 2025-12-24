<?php
include "../../server/coon.php";
if (isset($_POST['group_update'])) {
   
    
   
    $groupId = $_POST['groupId'];
   
    mysqli_query($con," $groupId");
   
    
}
?>


