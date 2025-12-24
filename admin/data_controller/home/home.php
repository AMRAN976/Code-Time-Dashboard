<?php


$sql = "SELECT 
l.LanguageName,
COUNT(ls.user_id) AS users_completed_first_lesson
FROM 
language l
LEFT JOIN 
categories c ON l.LanguageID = c.LanguageID
LEFT JOIN 
lessons le ON c.CategoriesID = le.CategoriesID
LEFT JOIN 
state_lessons ls ON le.LessonID = ls.lesson_id AND ls.status = 1
WHERE 
le.LessonID IN (
    SELECT MIN(le2.LessonID) 
    FROM lessons le2 
    JOIN categories c2 ON le2.CategoriesID = c2.CategoriesID 
    GROUP BY c2.LanguageID
)
GROUP BY 
l.LanguageName;
";

$result = mysqli_query($con, $sql);

$labels = [];
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['LanguageName'];
    $data[] = $row['users_completed_first_lesson'];
}

$labels_json = json_encode($labels);
$data_json = json_encode($data);





$sql_date = "SELECT * FROM user_visits ORDER BY visit_date ASC";
$result_data = mysqli_query($con, $sql_date);

$labels_data = [];
$data_data = [];
$monthly_data = [];

while ($row = mysqli_fetch_assoc($result_data)) {
    $visit_date = new DateTime($row['visit_date']);
    $month = $visit_date->format('Y-m');

    if (!isset($monthly_data[$month])) {
        $monthly_data[$month] = 0;
    }

    $monthly_data[$month] += $row['visit_count'];
}

// تحويل أسماء الأشهر ومجموع الزيارات إلى JSON
foreach ($monthly_data as $month => $total_visits) {
    $labels_data[] = $month;
    $data_data[] = $total_visits;
}

$labels_json1 = json_encode($labels_data);
$data_json1 = json_encode($data_data);







$sql1="SELECT COUNT(*) As sum FROM language;";
$r=mysqli_query($con, $sql1);
while ($show = mysqli_fetch_assoc($r)) {
  $dd = $show['sum'];
}
$sql2="SELECT COUNT(*) As users FROM users;";
$r=mysqli_query($con, $sql2);
while ($show = mysqli_fetch_assoc($r)) {
  $users = $show['users'];
}
mysqli_close($con);


function countAllDays($startDate) {
    $start = new DateTime($startDate);
    $end = new DateTime(); // استخدام التاريخ الحالي كتاريخ النهاية
    $interval = $start->diff($end);

    // متغير لتخزين عدد الأيام
    $totalDays = $interval->days + 1; // نضيف 1 لأن الفرق بين التواريخ لا يشمل اليوم الأول

    return $totalDays;
}

$startDate = '2025-02-01';
$date = countAllDays($startDate);


?>