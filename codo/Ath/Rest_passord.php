<?php
include "../server/coon.php";
$email = $_POST['email'];
$new_password = $_POST['password'];
$password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password='$password' WHERE email='$email'";
    if (mysqli_query($con, $sql)) {
        echo json_encode(["status" => "success", "message" => "تم تحديث كلمة المرور بنجاح!"]); 
    } else {
        echo json_encode(["status" => "error", "message" => "حدث خطأ أثناء تحديث كلمة المرور: " . mysqli_error($con)]);
    }

mysqli_close($con);

?>
