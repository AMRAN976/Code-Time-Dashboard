
<?php


if (isset($_POST['Messages_edt'])) {
$id = $_POST['MassgeID'];
$content = $_POST['MassgeContent'];

// تحديث الرسالة في قاعدة البيانات
$query = "UPDATE messages SET Message='$content' WHERE ChatID=$id";
mysqli_query($con, $query);
}
?>


