<!doctype html>
<?php


if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if (empty($_SESSION['name_employe'])) {
  header("Location: ../../index.php");
}
if (!empty($_SESSION['name_employe'])) {

  $stete = $_SESSION['stete'];
}

?>

<html lang="en">

<head>
  <title>code time</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="../../assets/css/Material+Icons.css" />
  <link rel="stylesheet" href="../../assets/css/font-awesome.min.css">
  <!-- Material Kit CSS -->
  <link href="../../assets/css/material-dashboard.css?v=2.1.0" rel="stylesheet" />
  <link href="../../assets/css/black-dashboard.css" rel="stylesheet" />
  <link rel="stylesheet" href="../../assets/css/all.min.css">
  <link rel="stylesheet" href="../../assets/css/all.css">
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="../../assets/css/home.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/tailwindcss-colors.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="stylesheet" href="../../assets/css/caht.css">
  <link rel="stylesheet" href="../../assets/css/modal.css">
  <style>
    .modal-content {
      direction: rtl;
    }
  </style>
</head>

<body class="dark-edition">

  <div class="wrapper ">
    <div class="side">
      <div class="sidebar" data-color="purple" data-background-color="black" data-image="./assets/img/sidebar-2.jpg">
        <div class="logo">
          <a href="" class="simple-text logo-normal">كود تايم</a>
        </div>
        <div class="sidebar-wrapper ps-container ps-theme-default" data-ps-id="3a8db1f4-24d8-4dbf-85c9-4f5215c1b29a">
          <ul class="nav">
            <li class="nav-item active">
              <a class="nav-link" href="../../view/home/home.php">
                <i class="icon fa-solid fa-house"></i>
                <p>الرئيسية</p>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="../../view/data_view/language_page.php">
                <i class="fa-solid fa-database"></i>
                <p>البيانات</p>
              </a>

            </li>

            <li class="nav-item ">
              <a class="nav-link" href="../../view/caht/group_view.php">
                <i class="fa-solid fa-comments"></i>
                <p>الدردشة</p>
              </a>
            </li>
            <li class="nav-item ">
              <a class="nav-link" href="../../view/mangaement/manage_user.php">
                <i class="fa-solid fa-users"></i>
                <p>إدارة المستخدمين</p>
              </a>
            </li>
            <?php
            if ($stete == "أدمن") {

              echo '<li class="nav-item ">
            <a class="nav-link" href="../../view/mangaement/manage_employe.php">
            <i class="fa-solid fa-user-tie"></i>
              <p>إدارة الموظفين</p>
            </a>
          </li>';
            }
            ?>
            <li class="nav-item " style="padding-top: 250px;">
              <a class="nav-link" href="../../data_controller/account/Logout.php">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <p>الخروج</p>
              </a>
            </li>

          </ul>
        </div>
      </div>
      <div class="main-panel">