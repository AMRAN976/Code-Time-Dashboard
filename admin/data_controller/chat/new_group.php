<?php
include "../../server/coon.php";
if (isset($_POST['group_sev'])) {
    $groupName = $_POST['groupName'];
    $image = $_FILES['groupImage'];



    // قراءة محتوى الصورة وتحويلها إلى Base64
    if ($image['error'] == UPLOAD_ERR_OK) {
        // استخدام fread بدلاً من file_get_contents
        $imageData = '';
        $file = fopen($image['tmp_name'], 'r');
        while (!feof($file)) {
            $imageData .= fread($file, 65536);
        }
        fclose($file);

        $base64Image = base64_encode($imageData);

        // تخزين البيانات في قاعدة البيانات
        $sql_1 = "INSERT INTO `groupchats` (`GroupChatsID`, `GroupTitle`, `GroupImage`) VALUES (NULL, ?,?)";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("ss", $groupName, $base64Image);
        $stmt->execute();

        $stmt->close();
        echo '<script>
        window.location.href = "group_view.php";
      </script>';
    } else {
        echo "عذرًا، حدث خطأ أثناء تحميل الصورة.";
    }
}

?>