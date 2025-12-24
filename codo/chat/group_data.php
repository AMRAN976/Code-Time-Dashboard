<?php 
include "../server/coon.php";
    $user =$_POST['user_id'];
    

    $a = mysqli_query($con,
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
        message_status ms ON m.ChatID = ms.chat_id AND ms.user_id = $user
    GROUP BY 
        groupc.GroupChatsID, groupc.GroupTitle
    ORDER BY 
        latest_message_time DESC
    ");

    $f = array();
    while ($r = mysqli_fetch_assoc($a)) {
        // تحقق من وجود رسائل
        if ($r['TotalMessages'] == 0) {
            $r['latest_message_content'] = "لا توجد رسائل لهذه المجموعة";
        } else {
            // تحديث محتوى آخر رسالة إذا كانت هناك رسائل
            $r['latest_message_content'] = $r['latest_message_content'] ?: "لا توجد رسائل لهذه المجموعة";
        }
        $f[] = $r;
    }

    echo json_encode($f);
?>