<?php
include "../../server/coon.php";



if (isset($_POST['Categories_save'])) {
   

    $CategoriesName = $_POST['CategoriesName'];
    $CategoriesContent = $_POST['CategoriesContent'];
    $language_id = $_POST['language_id'];
    // قراءة محتوى الصورة وتحويلها إلى Base64
   

    // تخزين البيانات في قاعدة البيانات
    $sql_check = "SELECT COUNT(*) as count FROM categories WHERE LanguageID = ?";
    $stmt_check = $con->prepare($sql_check);
    $stmt_check->bind_param("i", $language_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $row_check = $result_check->fetch_assoc();
    $isFirstCategory = ($row_check['count'] == 0);

    $stmt_check->close();

    // تخزين البيانات في قاعدة البيانات
    $sql_1 = "INSERT INTO categories (CategoriesID, CategoriesName, CategoriesContent, LanguageID) VALUES (NULL,?,?,?)";
    $stmt = $con->prepare($sql_1);
    $stmt->bind_param("sss", $CategoriesName, $CategoriesContent, $language_id);
    $stmt->execute();
    $CategoriesID = $stmt->insert_id;
    $stmt->close();

    // إضافة بيانات المستخدمين المتقدمين
    $sql_9 = "SELECT id FROM users";
    $result = $con->query($sql_9);

    if ($result->num_rows > 0) {
        $status = $isFirstCategory ? 1 : 0;
        $stmt = $con->prepare("INSERT INTO state_categroy (id, user_id, Categroy_id, status) VALUES (NULL, ?, ?, ?)");
        $stmt->bind_param("iii", $userID, $CategoriesID, $status);

        while ($row = $result->fetch_assoc()) {
            $userID = $row['id'];
            $stmt->execute();
        }

        $stmt->close();
        $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم الإرسال بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        echo $ms;
    } else {
        echo "No users found.";
    }
}

if (isset($_POST['Categories_update'])) {
 
    $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم الإرسال بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    echo $ms;
    $CategoriesName = $_POST['CategoriesName'];
    $CategoriesContent = $_POST['CategoriesContent'];
    $CategoriesID = $_POST['CategoriesID'];

    $sql_1 = "UPDATE `categories` SET `CategoriesName` = ?, `CategoriesContent` = ? WHERE `categories`.`CategoriesID` = ?";
    $stmt = $con->prepare($sql_1);
    $stmt->bind_param("sss", $CategoriesName, $CategoriesContent, $CategoriesID);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['del'])) {
    $sql_d = mysqli_query($con, "DELETE FROM categories WHERE `categories`.`CategoriesID` = '$_GET[del]'");
  
    
    echo '<script>
            window.location.href = "categories_page.php?language_id=' . $_GET['language_id'] . '";
          </script>';
  }