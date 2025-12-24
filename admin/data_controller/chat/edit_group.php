<?php
include "../../server/coon.php";
if (isset($_POST['group_update'])) {
  
    
    $groupName = $_POST['groupName'];
    $groupId = $_POST['groupId'];
    $image = $_FILES['groupImage'];
    
   

    // التحقق إذا تم تحميل صورة جديدة
    if ($image['error'] == UPLOAD_ERR_OK) {
        // قراءة محتوى الصورة وتحويلها إلى Base64
        $imageData = file_get_contents($image['tmp_name']);
        $base64Image = base64_encode($imageData);
         // تحديث البيانات بما في ذلك الصورة
  
        $sql_1 = "UPDATE `groupchats` SET `GroupTitle` = ?, `GroupImage` = ? WHERE `groupchats`.`GroupChatsID` = ?;";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("sss", $groupName, $base64Image, $groupId);
    } else {
        // تحديث البيانات بدون تغيير الصورة
        $sql_1 = "UPDATE `groupchats` SET `GroupTitle` = ? WHERE `groupchats`.`GroupChatsID` = ?;";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("ss", $groupName, $groupId);
    
    }

    $stmt->execute();
    $stmt->close();
    $ms = '<div class="alert alert-warning alert-dismissible fade show" 
    role="alert">تم تحديث البيانات بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    echo $ms;
    
}
?>


