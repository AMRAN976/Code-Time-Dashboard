<?php

function viewlessons()
{include "../server/coon.php";
    $CategoriesID = $_POST['CategoriesID'];
    $user_id =$_POST['user_id'];
    
    $a=mysqli_query($con,
    "SELECT lessons.*, state_lessons.*
    FROM lessons
    INNER JOIN state_lessons ON lessons.LessonID = state_lessons.lesson_id
    WHERE lessons.CategoriesID = $CategoriesID AND state_lessons.user_id=$user_id");
    $f=array();
    while($r=mysqli_fetch_assoc($a))
    {
           $f[]=$r;
    }

echo( json_encode($f));

mysqli_close($con);
}

function UpdateState_lessons()
{
    include "../server/coon.php";
    $user_id = $_POST['user_id'];
    $LanguageID = $_POST['LanguageID'];
    $lesson_id = $_POST['lesson_id'];
    $Degree =  $_POST['Degree'];
    $Categroy_id = $_POST['Categroy_id'];
    $LessonIdNext =  $_POST['LessonIdNext'];
    
   


if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// تحديث حالة الدروس وقيمة Degree
$sql_1 = "UPDATE `state_lessons` SET `status` = 1, `Degree` = '$Degree' WHERE user_id='$user_id' AND lesson_id='$lesson_id'";
if (mysqli_query($con, $sql_1)) {
    // جمع القيم الحالية للدرجات
    $i = mysqli_query($con, "SELECT SUM(ls.Degree) AS DegreeSum 
    FROM state_lessons ls 
    JOIN lessons l ON ls.lesson_id = l.LessonID     
    JOIN categories s ON l.CategoriesID = s.CategoriesID 
    JOIN language lg ON s.LanguageID = lg.LanguageID 
    WHERE lg.LanguageID = $LanguageID AND ls.user_id=$user_id");
    
    if ($i) {
        $row = mysqli_fetch_assoc($i);
        
        
        // تحديث ProgressStatus بقيمة Degree
        $o = "UPDATE `userprogress` 
              SET `ProgressStatus` = ProgressStatus + $Degree  
              WHERE UserID = '$user_id' AND LangugeID = '$LanguageID'";
        mysqli_query($con, $o);
        
        echo json_encode(["status" => "success", "message" => "تم تحديث البيانات بنجاح!"]);
   

    } else {
        echo "Error: " . mysqli_error($con);
    }   
        echo json_encode(["status" => "success", "message" => "تم تحديث كلمة المرور بنجاح!"]); 
    } else {
        echo json_encode(["status" => "error", "message" => "حدث خطأ أثناء تحديث كلمة المرور: " . mysqli_error($con)]);
    }

    if ($LessonIdNext != "00") {
        $sql_2="UPDATE `state_lessons` SET `status` = 2 WHERE user_id='$user_id' AND lesson_id='$LessonIdNext'";
        mysqli_query($con, $sql_2);
    } else {
        
    $current_category_id = $Categroy_id; // قم بتعديل هذا القيمة بحسب القسم الحالي

    // الاستعلام للحصول على عدد الدروس المنتهية
    $sql_completed_lessons = "
    SELECT COUNT(*) AS completed_lessons
    FROM state_lessons
    JOIN lessons ON state_lessons.lesson_id = lessons.LessonID
    WHERE lessons.CategoriesID = $current_category_id AND state_lessons.status =1 AND state_lessons.user_id = $user_id";
    
    $result = $con->query($sql_completed_lessons);
    $row = $result->fetch_assoc();
    $completed_lessons = $row['completed_lessons'];
    echo $completed_lessons ;
    // الحصول على العدد الكلي للدروس في القسم الحالي
    $sql_total_lessons = "
    SELECT COUNT(*) AS total_lessons
    FROM lessons
    WHERE CategoriesID = $current_category_id";
    
    $result = $con->query($sql_total_lessons);
    $row = $result->fetch_assoc();
    $total_lessons = $row['total_lessons'];
    echo $total_lessons ;
    if ($completed_lessons == $total_lessons) {
        // تحديث حالة القسم التالي
        $sql_update_next_category = "
        UPDATE state_categroy
        SET status = 1
        WHERE Categroy_id = (
          SELECT MIN(CategoriesID)
          FROM categories
          WHERE CategoriesID > $current_category_id
        )
        AND  user_id = $user_id";
        
        if ($con->query($sql_update_next_category) === TRUE) {
            echo "تم فتح القسم التالي بنجاح.";
        } else {
            echo "خطأ في فتح القسم التالي: " . $con->error;
        }
    
        // تحديث حالة أول درس في القسم الجديد
        $sql_update_first_lesson = "
        UPDATE state_lessons
        SET status = 2
        WHERE lesson_id = (
          SELECT LessonID
          FROM lessons
          WHERE CategoriesID = (
            SELECT MIN(Categroy_id)
            FROM state_categroy
            WHERE status = 1
            AND Categroy_id > $current_category_id
          )
          LIMIT 1
        )";
        
        if ($con->query($sql_update_first_lesson) === TRUE) {
            echo "تم فتح أول درس في القسم الجديد بنجاح.";
        } else {
            echo "خطأ في فتح أول درس في القسم الجديد: " . $con->error;
        }
    } else {
        echo "لم تكتمل جميع الدروس في القسم الحالي بعد.";
    }
    $con->close();
        }
    }

    switch($_GET['m'])
{
    case 1:viewlessons();break;
    case 2:UpdateState_lessons();break;
    
}
?>