<?php
include "../../server/coon.php";
if (isset($_POST['emlpoye_save'])) {
  
    // الحصول على البيانات من النموذج
    $name_employe = $_POST['name_employe'];
    $email_employe = $_POST['email_employe'];
    $password_employe = $_POST['password_employe'];
    $stete = $_POST['stete'];
    $password = password_hash($password_employe, PASSWORD_DEFAULT);
    
    
    $sql_1 = "INSERT INTO `employees` (`id_employe`, `name_employe`, `email_employe`, `password_employe`, `stete`) VALUES (NULL, ?, ?, ?, ?);";
    $stmt = $con->prepare($sql_1);
    $stmt->bind_param("ssss", $name_employe, $email_employe, $password,$stete);
    $stmt->execute();
    $LangugeID = $stmt->insert_id;
    $stmt->close();
   
}


if (isset($_POST['emlpoye_update'])) {
   
    // الحصول على البيانات من النموذج
    $id_employe = $_POST['id_employe'];
    $name_employe = $_POST['name_employe'];
    $email_employe = $_POST['email_employe'];
    $password_employe = $_POST['password_employe'];
    $stete = $_POST['stete'];
    $password = password_hash($password_employe, PASSWORD_DEFAULT);
    if($password_employe!=""){
    $sql_1 = "UPDATE `employees` SET `name_employe` = ?, `email_employe` = ?, `password_employe` = ?, `stete` = ? WHERE `employees`.`id_employe` = ?;";
    $stmt = $con->prepare($sql_1);
    $stmt->bind_param("sssss", $name_employe, $email_employe, $password,$stete,$id_employe);
    $stmt->execute();
    $LangugeID = $stmt->insert_id;
    $stmt->close();
    }else{
        $sql_1 = "UPDATE `employees` SET `name_employe` = ?, `email_employe` = ?, `stete` = ? WHERE `employees`.`id_employe` = ?;";
    $stmt = $con->prepare($sql_1);
    $stmt->bind_param("ssss", $name_employe, $email_employe,$stete,$id_employe);
    $stmt->execute();
    $LangugeID = $stmt->insert_id;
    $stmt->close();
    }
}
?>

