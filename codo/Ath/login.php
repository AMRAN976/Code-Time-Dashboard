<?php



function login(){
    include "../server/coon.php";
    $user_email = $_POST['email'];
    $entered_password =$_POST['password'];
    // تحقق من الاتصال بقاعدة البيانات
    if (mysqli_connect_errno()) {
        echo json_encode(["status" => "error", "message" => "Failed to connect to MySQL: " . mysqli_connect_error()]);
        exit();
    }

    // التحقق من عدم وجود حقول فارغة
    if (empty($user_email) || empty($entered_password)) {
        die("Email and password are required.");
    }
    
    // استعلام لجلب كلمة المرور المشفرة المخزنة في قاعدة البيانات بناءً على الإيميل
    $sql = "SELECT password FROM users WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_hashed_password = $row['password'];

        if (password_verify($entered_password,$stored_hashed_password)) {
            
           
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("s", $user_email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $user_id = $row['id'];
                echo json_encode(["status" => "success", "message" => "Login successful!", "user_id" => $user_id]);
            } else {
                echo json_encode(["status" => "error", "message" => "No user found with that email."]);
            }
                
            }else{
                echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
            }
           
        
    } else {
        echo json_encode(["status" => "error", "message" => "No user found with that email."]);
    }

    $stmt->close();
    mysqli_close($con);
}



function EditAconte(){
    include "../server/coon.php";
$name = $_POST['name'];
$email = $_POST['email'];
$image = $_POST['image'];



if (mysqli_connect_errno()) {
    echo json_encode(["status" => "error", "message" => "Failed to connect to MySQL: " . mysqli_connect_error()]);
    exit();
}

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $sql_1 = "UPDATE users SET name = ?, Image = ? WHERE email = ?";
    $stmt_1 = $con->prepare($sql_1);
    $stmt_1->bind_param("sss", $name, $image, $email);
    $stmt_1->execute();
    $stmt_1->close();
    echo json_encode(["status" => "success", "message" => "Record updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Email not found."]);
}

mysqli_close($con);

}

switch($_GET['m'])
{
    case 2:EditAconte();break;
 
    case 4:login();break;
    
}
?>