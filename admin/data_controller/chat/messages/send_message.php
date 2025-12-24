
<?php
include "../../../server/coon.php";
$message = $_POST['message'];
$groupId = $_POST['groupId'];

$sender_id ="1";


$sql = "INSERT INTO messages (Message, GroupID,Sender_Id,Timestamp) VALUES (?, ?,?, NOW())";
$stmt = $con->prepare($sql);
$stmt->bind_param("sii", $message, $groupId,$sender_id);
$stmt->execute();
$message_id = $stmt->insert_id;
$stmt->close();

// 2. جلب معرفات جميع المستخدمين في المجموعة باستثناء المرسل
$sql = "SELECT id FROM users WHERE id != ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $sender_id);
$stmt->execute();
$result = $stmt->get_result();
$users_id = [];
while ($row = $result->fetch_assoc()) {
    $users_id[] = $row['id'];
}
$stmt->close();

// 3. تحديث حالات الرسائل في جدول حالات الرسائل
foreach ($users_id as $user_id) {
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
echo '<script>
          window.location.href = "chat_view.php?language_id=' . $groupId . '";
        </script>';
?>