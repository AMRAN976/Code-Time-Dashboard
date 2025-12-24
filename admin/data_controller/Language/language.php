<?php
include "../../server/coon.php";
if (isset($_POST['Language_save'])) {
 
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // الحصول على البيانات من النموذج
    $LanguageName = $_POST['LanguageName'];
    $LanguageEdtor = $_POST['LanguageEdtor'];
    $image = $_FILES['LanguageImage'];

    // قراءة محتوى الصورة وتحويلها إلى Base64
    if ($image['error'] == UPLOAD_ERR_OK) {
        $imageData = '';
        $file = fopen($image['tmp_name'], 'r');
        while (!feof($file)) {
            $imageData .= fread($file, 65536);
        }
        fclose($file);

        $base64Image = base64_encode($imageData);

        // تخزين البيانات في قاعدة البيانات
        $sql_1 = "INSERT INTO language (LanguageID, LanguageName, language_imeg, LanguageEdtor) VALUES (NULL,?,?,?)";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("sss", $LanguageName, $base64Image, $LanguageEdtor);
        $stmt->execute();
        $LangugeID = $stmt->insert_id;
        $stmt->close();

        // إضافة بيانات المستخدمين المتقدمين
        $sql_9 = "SELECT id FROM users";
        $result = $con->query($sql_9);

        if ($result->num_rows > 0) {
            $stmt = $con->prepare("INSERT INTO userprogress (UserID, LangugeID) VALUES (?, ?)");

            while ($row = $result->fetch_assoc()) {
                $userID = $row['id'];
                $stmt->bind_param("ii", $userID, $LangugeID);
                $stmt->execute();
            }

            $stmt->close();
            
            $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم الإرسال بنجاح. سيتم تحويلك الآن<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            echo $ms;
        } else {
            echo "No users found.";
        }
    } else {
        echo "عذرًا، حدث خطأ أثناء تحميل الصورة.";
    }

    mysqli_close($con);
}





if (isset($_POST['Language_update'])) {


    // الحصول على البيانات من النموذج
    $LanguageID = $_POST['languageID'];
    $LanguageName = $_POST['languageName'];
    $editor = $_POST['languageEdtor'];
    $image = $_FILES['languageImage'];

    // التحقق إذا تم تحميل صورة جديدة
    if ($image['error'] == UPLOAD_ERR_OK) {
        // قراءة محتوى الصورة وتحويلها إلى Base64
        $imageData = file_get_contents($image['tmp_name']);
        $base64Image = base64_encode($imageData);

        // تحديث البيانات بما في ذلك الصورة
        $sql_1 = "UPDATE `language` SET `LanguageName` = ?, `language_imeg` = ?, `LanguageEdtor` = ? WHERE `LanguageID` = ?";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("sssi", $LanguageName, $base64Image, $editor, $LanguageID);
    } else {
        // تحديث البيانات بدون تغيير الصورة
        $sql_1 = "UPDATE `language` SET `LanguageName` = ?, `LanguageEdtor` = ? WHERE `LanguageID` = ?";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("ssi", $LanguageName, $editor, $LanguageID);
    }

    $stmt->execute();
    $stmt->close();
    $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم تحديث البيانات بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    echo $ms;
}
?>