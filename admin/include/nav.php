<?php

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if(empty($_SESSION['name_employe'])){
    header("Location: ../../index.php");
    }
if(!empty($_SESSION['name_employe'])){

$nam = $_SESSION['name_employe'];
}


function getCurrentPageName() {
    return basename($_SERVER['PHP_SELF'], ".php");
}

$pageName = getCurrentPageName();
$subPageName = ""; // اسم الصفحة الفرعية إذا كانت موجودة

if (isset($_GET['subpage'])) {
    $subPageName = $_GET['subpage'];
}

?>

<div class="content">
       
      <div class="container-fluid py-1 px-3">
      <nav aria-label="breadcrumb">
    <div class="row">
        <div class="col-xl-6">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5" style="background-color: #2b3449; margin-left: -29px; margin-right: -22px; color: white;">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                    <?php
                    echo ucfirst($pageName);
                    if (!empty($subPageName)) {
                        echo " / " . ucfirst($subPageName);
                    }
                    ?>
                </li>
            </ol>
        </div>
        <div class="col-xl-6" style="text-align: right;">
            <p style=" color: #2196F3;">
                <?php if (!empty($nam)) { echo $nam; } ?>
                <i class="fa-solid fa-user" style="font-size: 20px; padding-top: 13px;"></i>
            </p>
        </div>
    </div>
</nav>