<?php
include "../../server/coon.php";
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../data_controller/chat/edit_group.php";
include "../../data_controller/chat/new_group.php";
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


function displayDateTime($datetime)
{
    $date = new DateTime($datetime);
    $now = new DateTime();

    // الحصول على الفرق بين التاريخين
    $interval = $now->diff($date);

    // تحديد اليوم السابق باستخدام النسخ (clone)
    $yesterday = (clone $now)->modify('-1 day')->format('Y-m-d');

    // التحقق من أن التاريخ المعطى هو اليوم السابق
    if ($date->format('Y-m-d') == $yesterday) {
        return 'أمس';
    } elseif ($interval->invert == 1) {
        // إذا كان التاريخ قبل اليوم، أظهر التاريخ والوقت الكاملين
        return $date->format('Y-m-d');
    } else {
        // إذا كان التاريخ هو اليوم الحالي، أظهر الوقت فقط
        return formatTime($datetime);
    }
}



if (isset($_GET['del'])) {
    $sql_d = mysqli_query($con, "DELETE FROM groupchats WHERE `groupchats`.`GroupChatsID` = '" . $_GET['del'] . "'");
}


?>
<!-- start: Chat -->
<div class='container-fluid' style='direction: rtl; text-align: right;'>
    <div class='col-md-14'>
        <div class='card' style="height: 700px;background: #323847;">
            <div class="  d-flex justify-content-between align-items-center" style="
    height: 70px;
">

                <h4 class="card-title" style="color: #ffffff;margin-right: 20px;">قائمة الدردشات</h4>
                <p></p>
            </div>
            <div class="chat-container">
                <!-- start: Sidebar -->
                <aside class="chat-sidebar" style="background-color: #323847;">
                    <a href="#" class="chat-sidebar-logo">
                        <i class="ri-chat-1-fill"></i>
                    </a>
                    <ul class="chat-sidebar-menu">
                        <li class="active"><a href="#" data-title="Chats"><i class="ri-chat-3-line"></i></a></li>
                        <li><a href="#" data-title="Contacts" data-toggle="modal" data-target="#inputModal"><i class="ri-add-line"></i></a></li>


                        <li class="chat-sidebar-profile">
                            <button type="button" class="chat-sidebar-profile-toggle">

                            </button>
                            <ul class="chat-sidebar-profile-dropdown">
                                <li><a href="#"><i class="ri-user-line"></i> Profile</a></li>
                                <li><a href="#"><i class="ri-logout-box-line"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </aside>
                <!-- end: Sidebar -->
                <!-- start: Content -->
                <div class="chat-content" style="text-align: right;direction: rtl;">
                    <!-- start: Content side -->
                    <div class="content-sidebar" style="background-color: var(--white); width: -webkit-fill-available; display: flex;flex-direction: column;max-width: 1200px;position: initial;height: 100%;">
                        <div class="content-sidebar-title"></div>
                        <form action="" class="content-sidebar-form">
                            <input type="search" class="content-sidebar-input" style="background-color: #d9d9ffb8;" placeholder="Search...">
                            <button type="submit" class="content-sidebar-submit"><i class="ri-search-line"></i></button>
                        </form>
                        <div class="content-messages">
                            <ul class="content-messages-list">
                                <li class="content-message-title"><span>Recently</span></li>

                                <?php
                               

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

                                while ($show = mysqli_fetch_assoc($a)) {
                                    $time = displayDateTime($show['latest_message_time']);
                                    if ($show['TotalMessages'] == 0) {
                                        $show['latest_message_content'] = "لا توجد رسائل لهذه المجموعة";
                                    } else {
                                        $show['latest_message_content'] = $show['latest_message_content'] ?: "لا توجد رسائل لهذه المجموعة";
                                    }
                                    echo '
    <li style="
    height: 70px;
">
        <a href="chat_view.php?groupId=' . $show['GroupChatsID'] . '&nama=' . $show['GroupTitle'] . '" style="color: #000000;">
            <img src="data:image/jpeg;base64,' . $show['GroupImage'] . '" class="content-message-image">
            <span class="content-message-info">
                <span class="content-message-name">' . $show['GroupTitle'] . '</span>
                <span class="content-message-text">' . $show['latest_message_content'] . '</span>
            </span>
        </a>
        <span class="content-message-info" style="justify-content: end; margin-top: -50px;">
            <span class="content-message-time">' . $time . '</span>
            <div style="text-align: left; justify-content: end; padding-left: 20px; margin-top: -20px;">
                ' . ($show['DegreeSum'] != '0' ? '<span class="" style="font-size: 12px;width: 10px;width: 20px;font-weight: 500;/* color: var(--white); */background-color: var(--emerald-500);/* padding: 4px 4px; */border-radius: 10%;padding-right: 8px;padding-left: 8px;padding-top: 2px;padding-bottom: 2px;">' . $show['DegreeSum'] . '</span>' : '') . '
              
              
            </div >
            <div class="containera" style="
            padding-left: 20px;
            padding-top: 10px;
        ">  <button  
        class="ediatGroup-btn"
        style="
        border: 0px solid;
        margin: px;
        width: 40px;
        font-size: 15px;
        color: white;
        height: 20px;
        background: red;"
        data-toggle="modal" data-target="#editGroupModal" 
                      data-groupid="' . $show['GroupChatsID'] . '" 
                      data-groupname="' . $show['GroupTitle'] . '" 
                      data-groupimage="' . $show['GroupImage'] . '"
                      
        >تعديل</button>
            <a href="group_view.php?del=' . $show['GroupChatsID'] . '"><button style="
            border: 0px solid;
            margin: px;
            width: 40px;
            font-size: 15px;
            color: white;
            height: 20px;
            background: blue;">حذف</button></a>
            </div>
        </span>
        
    </li>';
                                }
                                ?>
                        </div>
                    </div>
                    <!-- end: Content side -->
                    <!-- start: Conversation -->

                    <!-- end: Content -->
                </div>
            </div>
        </div>
    </div>
    <!-- end: Chat -->


    <?php

    include "../../include/generateModal.php";
    $inputModal = [
        ['id' => 'groupName', 'label' => 'العنوان', 'name' => 'groupName', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
        ['id' => 'groupImage', 'label' => 'الصورة', 'name' => 'groupImage', 'type' => 'file', 'steta' => 'required', 'stataInput' => ''],

    ];


    generateModal('inputModal', 'inputModal', 'group_sev', $inputModal);
    include "../../include/footer.php";

    $edt = [

        ['id' => 'groupId', 'label' => 'رقم الجروب', 'name' => 'groupId', 'type' => 'text', 'stataInput' => 'true', 'steta' => 'required',],

        ['id' => 'groupName', 'label' => 'العنوان', 'name' => 'groupName', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
        ['id' => 'groupImage', 'label' => 'الصورة', 'name' => 'groupImage', 'type' => 'file', 'steta' => '', 'stataInput' => ''],
    ];


    generateModal('editGroupModal', 'editGroupModal', 'group_update', $edt);


    ?>