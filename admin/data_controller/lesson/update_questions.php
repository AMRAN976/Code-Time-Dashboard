
<?php
include "../../server/coon.php";

if (isset($_POST['Lesson_edit'])) {
    for ($i = 0; $i < 10; $i++) {
        if (isset($_POST["question$i"]) && !empty($_POST["question$i"])) {
            $question = $_POST["question$i"];
            $answers = isset($_POST["answers$i"]) ? json_encode($_POST["answers$i"]) : null;
            $correctIndex = $_POST["correctIndex$i"];
            $quizId = $_POST["quiz_id$i"];
            $lessonId = $_POST["lessonId"];
            
            // التحقق من وجود معرف السؤال
            if ($quizId === "000") {
                // إضافة سؤال جديد
                $insertQuizQuery = "INSERT INTO quizzes (LessonID, text, options, correctIndex) VALUES (?, ?, ?, ?)";
                $stmt = $con->prepare($insertQuizQuery);
                $stmt->bind_param("issi", $lessonId, $question, $answers, $correctIndex);
                if (!$stmt->execute()) {
                    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    خطأ في إضافة السؤال: " . $stmt->error . "
                    <button class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                }
            } else {
                // تحديث السؤال
                $updateQuizQuery = "UPDATE quizzes SET text=?, options=?, correctIndex=? WHERE QuizzesID=?";
                $stmt = $con->prepare($updateQuizQuery);
                $stmt->bind_param("ssii", $question, $answers, $correctIndex, $quizId);
                if (!$stmt->execute()) {
                    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    خطأ في تحديث السؤال بمعرف $quizId: " . $stmt->error . "
                    <button class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                }
            }
            $stmt->close();
        }
    }
    $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم تحديث الأسئلة بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    echo $ms;
}

?>

