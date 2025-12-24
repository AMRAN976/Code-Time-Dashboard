<?php


function UPDATE_Message_Status(){
    include "../server/coon.php";
    $user= $_POST['user_id'];
    $GroupID= $_POST['GroupID'];
    
    mysqli_query($con,
    "UPDATE 
        message_status ms
    JOIN 
        messages m ON ms.chat_id = m.ChatID
    SET 
        ms.state = 0
    WHERE 
        m.GroupID = $GroupID AND ms.user_id = $user
    "
);
   
}

function ViewMessage(){
    include "../server/coon.php";
    $GroupID= $_POST['GroupID'];
    
    $a=mysqli_query($con,
    "SELECT m.* ,user.* 
    FROM messages m
    JOIN users user  ON user.id = m.Sender_Id
    WHERE m.GroupID = $GroupID ORDER BY  m.Timestamp ASC");
    $f=array();
    while($r=mysqli_fetch_assoc($a))
    {
       $f[]=$r;
    }
    echo( json_encode($f));
    mysqli_close($con);

}
function SendMessage(){

    include "../server/coon.php";
$group_id = $_POST['GroupID']; // معرف المجموعة
$sender_id = $_POST['Sender_id']; // معرف المستخدم المرسل
$message_content =$_POST['Massge']; // محتوى الرسالة

// 1. إضافة الرسالة الجديدة إلى جدول الرسائل
$sql = "INSERT INTO messages (Message, GroupID,Sender_Id,Timestamp) VALUES (?, ?,?, NOW())";
$stmt = $con->prepare($sql);
$stmt->bind_param("sii", $message_content, $group_id,$sender_id);
$stmt->execute();
$message_id = $stmt->insert_id;
$stmt->close();

// 2. جلب معرفات جميع المستخدمين في المجموعة باستثناء المرسل
$sql = "SELECT id FROM users WHERE id != ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $sender_id);
$stmt->execute();
$result = $stmt->get_result();
$user_ids = [];
while ($row = $result->fetch_assoc()) {
    $user_ids[] = $row['id'];
}
$stmt->close();

// 3. تحديث حالات الرسائل في جدول حالات الرسائل
foreach ($user_ids as $user_id) {
    $sql = "INSERT INTO message_status (chat_id, user_id, state) VALUES (?, ?, 1)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ii", $message_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

// 4. تحديث حالة الرسالة للمرسل لتكون مقروءة
$sql = "INSERT INTO message_status (chat_id, user_id, state) VALUES (?, ?, 0)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $message_id, $sender_id);
$stmt->execute();
$stmt->close();

echo "Message added and statuses updated successfully.";

$con->close();

}


switch($_GET['m'])
{
    case 1:ViewMessage();break;
    case 2:UPDATE_Message_Status();break;
    case 3:SendMessage();break;
    
}

?>