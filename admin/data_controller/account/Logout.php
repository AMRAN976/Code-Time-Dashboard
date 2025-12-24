<?php
    session_start();
    unset($_SESSION['name_employe']);
    unset($_SESSION['stete']);
    header('location:../../index.php');
   
   
?> 
