<?php

if (isset($_POST['LessonDataEdit'])) {
    $LessonName = $_POST['lessontitle'];
    $LessonContent = $_POST['TextContent'];
    $LessonID = $_POST['Id'];
    $LessonVideoLink = $_POST['VideoLink'];
    $sql_1 = "UPDATE lessons SET LessonTitle = ?, VideoLink = ?, TextContent = ? WHERE lessons.LessonID = ?";
    $stmt = $con->prepare($sql_1);
    $stmt->bind_param("ssss", $LessonName, $LessonVideoLink, $LessonContent, $LessonID);
    $stmt->execute();
    $stmt->close();
    $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم تحديث بيانات الدرس بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    echo $ms;
}
?>