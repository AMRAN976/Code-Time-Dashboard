
<?php
include "../../../server/coon.php"; // تأكد من أن الملف موجود ويتم تضمينه بشكل صحيح
include "update_message.php"; // تحقق من المسار الصحيح للملف

$GroupId = $_GET["groupId"] ?? 1;

function formatTime($datetime)
{
    $date = new DateTime($datetime);
    $time = $date->format('h:i A');
    $time = str_replace('AM', 'ص', $time);
    $time = str_replace('PM', 'م', $time);
    return $time;
}

if (!$con) {
    header('Content-Type: application/json');
    echo json_encode(array("error" => "Connection failed: " . mysqli_connect_error()));
    exit();
}

$a = mysqli_query($con, "SELECT m.*, u.* FROM messages m JOIN users u ON m.Sender_Id = u.id WHERE m.GroupID = $GroupId ORDER BY Timestamp ASC");

if (!$a) {
    header('Content-Type: application/json');
    echo json_encode(array("error" => "Query failed: " . mysqli_error($con)));
    exit();
}

$messages = [];

while ($message = mysqli_fetch_assoc($a)) {
    $alignment = $message['Sender_Id'] != '1' ? 'me' : 'other';
    $formattedTime = formatTime($message['Timestamp']);
    $image = $message['Image'];

    $messages[] = [
        'chatID' => $message['ChatID'],
        'alignment' => $alignment,
        'messageContent' => htmlspecialchars($message['Message']),
        'time' => $formattedTime,
        'image' => $image,
        'senderID' => $message['Sender_Id'],
        'name' => $message['name']
    ];
}

header('Content-Type: application/json');
echo json_encode($messages);

mysqli_close($con);
?>

