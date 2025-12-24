<?php
    include "../server/coon.php";
    $Language_ID = $_POST['LanguageID'];
    $user_id =$_POST['user_id'];
   
    $a=mysqli_query($con,
    "SELECT categories.*, state_categroy.*
    FROM categories
    INNER JOIN state_categroy ON categories.CategoriesID = state_categroy.Categroy_id
    WHERE categories.LanguageID = $Language_ID AND state_categroy.user_id=$user_id");
    $f=array();
    while($r=mysqli_fetch_assoc($a))
    {
           $f[]=$r;
    }
    $o=mysqli_query($con,"SELECT SUM(ls.Degree) AS DegreeSum 
    FROM state_lessons ls 
    JOIN lessons l ON ls.lesson_id = l.LessonID     
    JOIN categories s ON l.CategoriesID = s.CategoriesID 
    JOIN language lg ON s.LanguageID = lg.LanguageID 
    WHERE lg.LanguageID = $Language_ID AND ls.user_id=$user_id");
    $l=array();
    while($z=mysqli_fetch_assoc($o))
    {
           $l[]=$z;
    }
    $sql = "SELECT `rank`
    FROM (
        SELECT uspro.*, user.*, 
               ROW_NUMBER() OVER (ORDER BY uspro.`ProgressStatus` DESC) AS `rank`
        FROM userprogress uspro
        JOIN users user ON uspro.UserID = user.id
        ORDER BY uspro.`ProgressStatus` DESC
    ) AS ranked_users
    WHERE ranked_users.UserID = ?";
    
    $stmt = $con->prepare($sql);
    $UserID = $user_id ; 
    $stmt->bind_param("i", $UserID);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $r = array();
    if ($result && $result->num_rows > 0) {
        $r[] = mysqli_fetch_assoc($result);
    }else{
        $r[]=[0];
    }
    $User_query = "SELECT * FROM users WHERE id = ?";
    
    $stmt = $con->prepare($User_query);
    $UserID = $user_id ; 
    $stmt->bind_param("i", $UserID);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $User_data = array();
    if ($result && $result->num_rows > 0) {
        $User_data[] = mysqli_fetch_assoc($result);
    }
    echo (json_encode(['a'=>$l,'n'=>$f,'r'=>$r,'User_data'=>$User_data]));

mysqli_close($con);


?>