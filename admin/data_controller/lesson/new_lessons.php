<?php
if (isset($_POST['Lesson_sev'])) {
    $LessonName = $_POST['lessontitle'];
    $categoriesname = $_POST['categoriesname'];
    $LessonContent = $_POST['TextContent'];
    $categoriesid = $_POST['categoriesid'];
    $LessonVideoLink = $_POST['VideoLink'];

    // التحقق من وجود دروس في القسم
    $sql_check_category = "SELECT COUNT(*) as count FROM lessons WHERE CategoriesID = ?";
    $stmt_check_category = $con->prepare($sql_check_category);
    $stmt_check_category->bind_param("i", $categoriesid);
    $stmt_check_category->execute();
    $result_check_category = $stmt_check_category->get_result();
    $row_check_category = $result_check_category->fetch_assoc();
    $isFirstLessonInCategory = ($row_check_category['count'] == 0);
    $stmt_check_category->close();

    // التحقق من كون القسم هو الأول في اللغة
    $sql_get_languageid = "SELECT LanguageID FROM categories WHERE CategoriesID = ?";
    $stmt_get_languageid = $con->prepare($sql_get_languageid);
    $stmt_get_languageid->bind_param("i", $categoriesid);
    $stmt_get_languageid->execute();
    $result_get_languageid = $stmt_get_languageid->get_result();
    $row_get_languageid = $result_get_languageid->fetch_assoc();
    $languageid = $row_get_languageid['LanguageID'];
    $stmt_get_languageid->close();

    $sql_check_first_category_in_language = "SELECT COUNT(*) as count FROM categories WHERE LanguageID = ? AND CategoriesID <= ?";
    $stmt_check_first_category_in_language = $con->prepare($sql_check_first_category_in_language);
    $stmt_check_first_category_in_language->bind_param("ii", $languageid, $categoriesid);
    $stmt_check_first_category_in_language->execute();
    $result_check_first_category_in_language = $stmt_check_first_category_in_language->get_result();
    $row_check_first_category_in_language = $result_check_first_category_in_language->fetch_assoc();
    $isFirstCategoryInLanguage = ($row_check_first_category_in_language['count'] == 1); // أول قسم في اللغة
    $stmt_check_first_category_in_language->close();

    // تخزين البيانات في قاعدة البيانات
    $sql_insert_lesson = "INSERT INTO lessons (LessonID, CategoriesID, LessonTitle, VideoLink, TextContent) VALUES (NULL, ?, ?, ?, ?)";
    $stmt_insert_lesson = $con->prepare($sql_insert_lesson);
    $stmt_insert_lesson->bind_param("ssss", $categoriesid, $LessonName, $LessonVideoLink, $LessonContent);
    $stmt_insert_lesson->execute();
    $LessonID = $stmt_insert_lesson->insert_id;
    $stmt_insert_lesson->close();

    // إضافة بيانات المستخدمين المتقدمين
    $sql_get_users = "SELECT id FROM users";
    $result_users = $con->query($sql_get_users);

    if ($result_users->num_rows > 0) {
        $status = ($isFirstLessonInCategory && $isFirstCategoryInLanguage) ? 2 : 0;
        $stmt_insert_state = $con->prepare("INSERT INTO state_lessons (id, user_id, lesson_id, status, Degree) VALUES (NULL, ?, ?, ?, ?)");
        $stmt_insert_state->bind_param("iiii", $userID, $LessonID, $status, $score);

        // تعريف قائمة الدرجات
        $scores = [10, 20, 30];
        $i = 0;

        while ($row = $result_users->fetch_assoc()) {
            $userID = $row['id'];

            // تحديد الدرجة للمستخدم الأول والثاني والثالث
            if ($i < 3 && $status == 2) {
                $score = $scores[$i];
                $i++;
            } else {
                $score = 0;
            }

            $stmt_insert_state->execute();

            // تعديل الدرجات في جدول userprogress
            $stmt_update_progress = $con->prepare("UPDATE userprogress SET ProgressStatus = ? WHERE LangugeID = ? AND UserID = ?");
            $stmt_update_progress->bind_param("iii", $score, $languageid, $userID);
            $stmt_update_progress->execute();
            $stmt_update_progress->close();
        }

        $stmt_insert_state->close();

        for ($i = 1; $i < 8; $i++) {
            if (!empty($_POST["question$i"])) {
                $question = $_POST["question$i"];
                $answers = json_encode($_POST["answers$i"]);
                $correctIndex = $_POST["correctIndex$i"];
                $sql_insert_question = "INSERT INTO quizzes (QuizzesID, LessonID, text, options, correctIndex) VALUES (NULL, ?, ?, ?, ?)";
                $stmt_insert_question = $con->prepare($sql_insert_question);
                $stmt_insert_question->bind_param("ssss", $LessonID, $question, $answers, $correctIndex);
                $stmt_insert_question->execute();
                $stmt_insert_question->close();
            }
        }

        echo '<script>
        window.location.href = "lectures_page.php?id=' . $categoriesid . '&nama=' . $categoriesname . '";
        </script>';
    }
}
?>