<?php
include "../server/coon.php";

$user_id = $_POST['user_id'];
$Language_ID = $_POST['LanguageID'];


$o = mysqli_query($con, "SELECT 
    language.LanguageName AS language_name, language.language_imeg,
    COUNT(DISTINCT CASE WHEN state_lessons.status = 1 THEN lessons.LessonID END) AS completed_lessons,
    COUNT(DISTINCT lessons.LessonID) AS total_lessons
    FROM language
    LEFT JOIN categories ON language.LanguageID = categories.LanguageID
    LEFT JOIN lessons ON categories.CategoriesID = lessons.CategoriesID
    LEFT JOIN state_lessons ON lessons.LessonID = state_lessons.lesson_id 
    WHERE state_lessons.user_id = $user_id  AND categories.CategoriesID IS NOT NULL 
    AND lessons.LessonID IS NOT NULL
    GROUP BY language.LanguageID");

$l = array();
while ($r = mysqli_fetch_assoc($o)) {
    $l[] = $r;
}
$Degree = mysqli_query($con, "SELECT SUM(ls.Degree) AS DegreeLanguageSum 
    FROM state_lessons ls 
    JOIN lessons l ON ls.lesson_id = l.LessonID     
    JOIN categories s ON l.CategoriesID = s.CategoriesID 
    JOIN language lg ON s.LanguageID = lg.LanguageID 
    WHERE lg.LanguageID = $Language_ID AND ls.user_id=$user_id");
$SumDegree = array();
while ($z = mysqli_fetch_assoc($Degree)) {
    $SumDegree[] = $z;
}

$sql = "SELECT `rank`
FROM (
    SELECT uspro.*, user.*, 
           ROW_NUMBER() OVER (ORDER BY uspro.`ProgressStatus` DESC) AS `rank`
    FROM userprogress uspro
    JOIN users user ON uspro.UserID = user.id
    ORDER BY uspro.`ProgressStatus` DESC
) AS ranked_users
WHERE ranked_users.UserID = ?";

$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$f = array();
if ($result && $result->num_rows > 0) {
    $f[] = mysqli_fetch_assoc($result);
} else {
    $f[] = [0];
}
$query3 = mysqli_query($con, "SELECT SUM(userprogress.ProgressStatus) AS DegreeSum,users.name 
    FROM userprogress 
    JOIN users ON userprogress.UserID = users.id
    WHERE userprogress.UserID =$user_id");
$Date3 = array();
while ($z = mysqli_fetch_assoc($query3)) {
    $Date3[] = $z;
}
echo json_encode(['languages' => $l, 'ranked_users' => $f, 'DegreeSum' => [$Date3, $SumDegree]]);

mysqli_close($con);
?>