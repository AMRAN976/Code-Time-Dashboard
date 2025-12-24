<?php
include "server/coon.php";

function formatTime($datetime)
{
    $date = new DateTime($datetime);
    $time = $date->format('h:i A');
    $time = str_replace('AM', 'ص', $time);
    $time = str_replace('PM', 'م', $time);
    return $time;
}

function displayDateTime($datetime)
{
    $date = new DateTime($datetime);
    $now = new DateTime();
    $interval = $now->diff($date);
    $yesterday = (clone $now)->modify('-1 day')->format('Y-m-d');

    if ($date->format('Y-m-d') == $yesterday) {
        return 'أمس';
    } elseif ($interval->invert == 1) {
        return $date->format('Y-m-d');
    } else {
        return formatTime($datetime);
    }
}


$a = mysqli_query(
    $con,
    "SELECT 
        groupc.*,
        COUNT(CASE WHEN ms.state = 1 THEN 1 ELSE NULL END) AS DegreeSum,
        COUNT(ms.state) AS TotalMessages,
        MAX(m.Timestamp) AS latest_message_time,
        (
            SELECT m2.Message 
            FROM messages m2 
            WHERE m2.GroupID = groupc.GroupChatsID 
            ORDER BY m2.Timestamp DESC 
            LIMIT 1
        ) AS latest_message_content
    FROM 
        groupchats groupc
    LEFT JOIN 
        messages m ON groupc.GroupChatsID = m.GroupID
    LEFT JOIN 
        message_status ms ON m.ChatID = ms.chat_id AND ms.user_id = 1
    GROUP BY 
        groupc.GroupChatsID, groupc.GroupTitle
    ORDER BY 
        latest_message_time DESC"
);

$groups = [];
while ($show = mysqli_fetch_assoc($a)) {
    $time = displayDateTime($show['latest_message_time']);
    $latest_message_content = $show['TotalMessages'] == 0 ? "لا توجد رسائل لهذه المجموعة" : ($show['latest_message_content'] ?: "لا توجد رسائل لهذه المجموعة");
    $groups[] = [
        'GroupChatsID' => $show['GroupChatsID'],
        'GroupTitle' => $show['GroupTitle'],
        'GroupImage' => $show['GroupImage'],
        'DegreeSum' => $show['DegreeSum'],
        'latest_message_content' => $latest_message_content,
        'time' => $time
    ];
}
echo json_encode($groups);
mysqli_close($con);
?>

