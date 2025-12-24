<?php
include "../../server/coon.php";
include "../../include/sidebar.php";
include "../../data_controller/chat/messages/update_message.php";
$GroupId = $_GET["groupId"] ?? 1;

if (isset($_GET['del']) && isset($_GET['groupId'])) {
    $sql_d = mysqli_query($con, "DELETE FROM messages WHERE ChatID='" . $_GET['del'] . "'");
    echo '<script>
    window.location.href = "chat_view.php?groupId=' . $_GET['groupId'] . '";
    </script>';
}

mysqli_query(
    $con,
    "UPDATE 
        message_status ms
    JOIN 
        messages m ON ms.chat_id = m.ChatID
    SET 
        ms.state = 0
    WHERE 
        m.GroupID = $GroupId AND ms.user_id = 1
    "
);






function formatTime($datetime)
{
    // تحويل النص إلى كائن DateTime
    $date = new DateTime($datetime);

    // الحصول على الوقت بصيغة 12 ساعة (صباحاً ومساءً)
    $time = $date->format('h:i A');

    // استبدال "AM" بـ "ص" و "PM" بـ "م"
    $time = str_replace('AM', 'ص', $time);
    $time = str_replace('PM', 'م', $time);

    return $time;
}
?>

<div class="content">
    <div class="container-fluid py-1 px-3">
        <div class="chat-container">
            <div class="chat-header">
                <?php
                $group_query = mysqli_query($con, "SELECT * FROM groupchats WHERE GroupChatsID = $GroupId");
                while ($show = mysqli_fetch_assoc($group_query)) {
                    echo '<img src="data:image/jpeg;base64,' . $show['GroupImage'] . '" class="content-message-image" >
               
                <div class="chat-group-name">' . $show['GroupTitle'] . '</div>';
                } ?>
                <div class="chat-options">⋮</div>
            </div>

            <div class="chat-messages" id="chat-messages"style='direction: rtl; text-align: right;'>
            </div>

            <div class="chat-input">
                <input type="text" id="message-input" placeholder="أكتب رسالة...">
                <button onclick="sendMessage()">إرسال</button>
            </div>
        </div>
    </div>
</div>

<?php
    include "../../include/generateModal.php";

    $editFields = [
        ['id' => 'MassgeID', 'label' => 'رقم الرسالة', 'name' => 'MassgeID', 'type' => 'text', 'stataInput' => 'true', 'steta' => 'required'],
        ['id' => 'MassgeContent', 'label' => 'محتوى الرسالة', 'name' => 'MassgeContent', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
    ];

    generateModal('aeditModal', 'تعديل القسم', 'Messages_edt', $editFields);
    ?>

<?php


?>
<script>


function fetchMessages() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '../../data_controller/chat/messages/fetch_messages.php?groupId=<?= $GroupId?>', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            console.log(xhr.responseText); // عرض محتوى الاستجابة للتصحيح
            if (xhr.status === 200) {
                try {
                    const messages = JSON.parse(xhr.responseText);
                    const chatMessagesContainer = document.getElementById('chat-messages');
                    chatMessagesContainer.innerHTML = ''; // مسح الرسائل السابقة

                    messages.forEach(message => {
                        const senderName = (message.senderID == '1') ? 'Admin' : 'User'; // تعديل هذه القيمة حسب الحاجة
                        chatMessagesContainer.innerHTML += `
                        <div class="container">
                        <div class="message ${message.alignment}" data-id="${message.chatID}">
                            ${message.senderID == '1' ? `
                                <button type="button" data-toggle="modal" data-target="#aeditModal" 
                                data-id="${message.chatID}" 
                                data-content="${message.messageContent}" class="bbbbbb ediatMassge-btn">
                                <i class="fas fa-edit mr-2"></i></button>
                                <a href="chat_view.php?del=${message.chatID}&&groupId=<?= $GroupId?>"><button type="button" class="bbbbbb"><i class="fas fa-trash-alt mr-2"></i>
                                </button></a>
                                <div class="message-content">
                                <div style="font-size: 10px;">${message.name}</div>
                                <div>${message.messageContent}</div>
                                </div>
                            <img style="margin-left: 10px;" src="data:image/jpeg;base64,${message.image}" class="content-message-image">
                                ` : ''}
                           
                            ${message.senderID != '1' ? `
                                <img style="margin-left: 10px;" src="data:image/jpeg;base64,${message.image}" class="content-message-image">
                                <div class="message-content">
                                <div style="font-size: 10px;">${message.name}</div>
                                <div>${message.messageContent}</div>
                                </div>
                            
                                <a href="chat_view.php?del=${message.chatID}&&groupId=<?= $GroupId?>">
                                
                                <button type="button" class="bbbbbb">
                                <i class="fas fa-trash-alt mr-2"></i>
                                </button></a>` : ''}
                            <div class="message-time">${message.time}</div>
                            
                        </div>
                    </div>
                        `;
                    });
                    setupEditButtons(); // تفعيل الأزرار بعد جلب الرسائل
                } catch (e) {
                    console.error('Failed to parse JSON:', e);
                    console.error('Response:', xhr.responseText); // عرض الاستجابة للتصحيح
                }
            } else {
                console.error('Failed to fetch messages:', xhr.status, xhr.statusText);
            }
        }
    };
    xhr.send();
}



function setupEditButtons() {
    const editButtons = document.querySelectorAll('.ediatMassge-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            var massgeId = button.getAttribute('data-id');
            var massgeContent = button.getAttribute('data-content');
          
            document.getElementById('MassgeID').value = massgeId;
            document.getElementById('MassgeContent').value = massgeContent;
            $('#aeditModal').modal('show');
        });
    });
}

// استدعاء fetchMessages كل 5 ثوانٍ
setInterval(fetchMessages, 5000);

function sendMessage() {
    const message = document.getElementById('message-input').value;
    if (message.trim() === '') {
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '../../data_controller/chat/messages/send_message.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            fetchMessages(); // تحديث قائمة الرسائل بعد الإرسال
            document.getElementById('message-input').value = ''; // تفريغ حقل الإدخال
        }
    };
    xhr.send(`message=${message}&groupId=<?= $GroupId?>`);
}

document.addEventListener('DOMContentLoaded', (event) => {
    fetchMessages(); // جلب الرسائل عند تحميل الصفحة لأول مرة
});




</script>
<script>
    function toggleActions(button) {
        const actionMenu = button.nextElementSibling;
        const isVisible = actionMenu.style.display === 'inline-block';
        actionMenu.style.display = isVisible ? 'none' : 'inline-block';
    }
</script>
   <!-- Include your modal here -->
  



<?php

 include "../../include/footer.php";
?>
<style>
.message-header {
    display: flex;
    justify-content: space-between;
    font-size: 0.8em; /* تقليل حجم الخط */
    color: #666; /* اختيار لون مناسب */
    margin-bottom: 5px; /* إضافة مسافة صغيرة أسفل الاسم */
}

.message-content {
    margin-top: 5px; /* إضافة مسافة صغيرة أعلى الرسالة */
}

</style>