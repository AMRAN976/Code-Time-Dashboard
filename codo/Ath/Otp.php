<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';


function sendVerificationEmail($email, $verificationCode) {
    $mail = new PHPMailer(true);

    try {
        // إعدادات الخادم
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // خادم SMTP لـ Gmail
        $mail->SMTPAuth = true;
        $mail->Username = 'itamran3@gmail.com'; // أدخل بريدك الإلكتروني Gmail
        $mail->Password = 'yfze ywmp rfwf fwxy'; // أدخل كلمة مرور بريدك الإلكتروني Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // إعدادات المرسل والمستلم
        $mail->setFrom('itamran3@gmail.com', 'Code Temie');
        $mail->addAddress($email);

        // إعداد محتوى البريد الإلكتروني
        $mail->isHTML(true);
        $mail->Subject = 'Email Verification';
        $mail->Body = 'Your verification code is: ' . $verificationCode;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}


function OTP_Sand()
{
    include "../server/coon.php";
    $email = $_POST['email'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con, $sql);
    $verificationCode = mt_rand(00000,99999);
    if (mysqli_num_rows($result) > 0) {
        $sql_2= "DELETE FROM email_verification WHERE `email_verification`.`email` = '$email'";
        $a = mysqli_query($con, $sql_2);
        sendVerificationEmail($email, $verificationCode);
        $sql = "INSERT INTO `email_verification` (`id`, `email`, `verification_code`) VALUES (NULL, '$email ', '$verificationCode')";
        $a=mysqli_query($con,$sql);
        echo json_encode(["status" => "success", "message" => "Login successful!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
    }

    mysqli_close($con);
}


// 
function OTP_Auth()
{
    $email = $_POST['email'];
    $verification_code = $_POST['verification_code'];
    include "../server/coon.php";
    $sql = "SELECT * FROM email_verification WHERE email='$email' AND verification_code='$verification_code'";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(["status" => "success", "message" => "Login successful!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
    }
}

function Registration(){
    
    $email = $_POST['email'];
    include "../server/coon.php";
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
        echo json_encode(["status" => "error", "message" => "Email already exists."]);

    } else {
        $sql_2= "DELETE FROM email_verification WHERE `email_verification`.`email` = '$email'";
        $a = mysqli_query($con, $sql_2);
        $verificationCode = mt_rand(00000,99999);
        sendVerificationEmail($email, $verificationCode);
        $sql_3 = "INSERT INTO email_verification (id, email, verification_code) VALUES (NULL, '$email', '$verificationCode')";
        $a = mysqli_query($con, $sql_3);
        
        echo json_encode(["status" => "success", "message" => "verificationCode successful!"]); // تضمين معرف المستخدم في الاستجابة
   }
   mysqli_close($con);
}


function OTP_Auth_Registration()
{
    $email = $_POST['email'];
    $verification_code = $_POST['verification_code'];
    $name = $_POST['name'];
    $passwordu = $_POST['password'];
    $Image = $_POST['Image'];
    include "../server/coon.php";
    $password = password_hash($passwordu, PASSWORD_DEFAULT);
    $sql = "SELECT * FROM email_verification WHERE email=? AND verification_code=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $email, $verification_code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $sql_1 = "INSERT INTO users (id, name, email, password, Image) VALUES (NULL, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql_1);
        $stmt->bind_param("ssss", $name, $email, $password, $Image);
        $stmt->execute();
        $user_id = $stmt->insert_id;
        $stmt->close();

        // الحصول على أول درس في كل لغة وتحديث حالته إلى ٢
        $sql_2 = "SELECT l.LessonID, c.LanguageID
                  FROM lessons l
                  JOIN categories c ON l.CategoriesID = c.CategoriesID
                  JOIN (SELECT CategoriesID, MIN(LessonID) AS FirstLessonID 
                        FROM lessons 
                        GROUP BY CategoriesID) fl 
                  ON l.LessonID = fl.FirstLessonID";
        $result = $con->query($sql_2);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $lesson_id = $row['LessonID'];
                $status = "2";

                $sql_3 = "INSERT INTO state_lessons (user_id, lesson_id, status) VALUES (?, ?, ?)";
                $stmt = $con->prepare($sql_3);
                $stmt->bind_param("iis", $user_id, $lesson_id, $status);
                $stmt->execute();
                $stmt->close();
            }

            // تحديث حالة بقية الدروس إلى 0
            $sql_4 = "SELECT l.LessonID 
                      FROM lessons l
                      LEFT JOIN (SELECT MIN(LessonID) AS FirstLessonID 
                                 FROM lessons 
                                 GROUP BY CategoriesID) fl 
                      ON l.LessonID = fl.FirstLessonID
                      WHERE fl.FirstLessonID IS NULL";
            $result = $con->query($sql_4);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $lesson_id = $row['LessonID'];
                    $status = "0";

                    $sql_5 = "INSERT INTO state_lessons (user_id, lesson_id, status) VALUES (?, ?, ?)";
                    $stmt = $con->prepare($sql_5);
                    $stmt->bind_param("iis", $user_id, $lesson_id, $status);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                echo "No lessons found.";
            }
        } else {
            echo "No lessons found.";
        }

        // باقي الكود لإدراج الأقسام وتحديث الحالة كما هو
        $sql_6 = "SELECT CategoriesID FROM categories";
        $result = $con->query($sql_6);

        if ($result->num_rows > 0) {
            $first_category = true;
            while ($row = $result->fetch_assoc()) {
                $CategoriesID = $row['CategoriesID'];
                if ($first_category) {
                    $status = "1";
                    $first_category = false;
                } else {
                    $status = "0";
                }
                $sql_7 = "INSERT INTO state_categroy (user_id, Categroy_id, status) VALUES (?, ?, ?)";
                $stmt = $con->prepare($sql_7);
                $stmt->bind_param("iis", $user_id, $CategoriesID, $status);
                $stmt->execute();
                $stmt->close();
            }
        } else {
            echo "No categories found.";
        }
        // تحديث حالات أول قسم في كل لغة إلى 1
        $sql_8 = "SELECT LanguageID FROM language";
        $result = $con->query($sql_8);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $LanguageID = $row['LanguageID'];
                
                // الحصول على أول قسم لكل لغة
                $sql_9 = "SELECT CategoriesID FROM categories WHERE LanguageID = ? ORDER BY CategoriesID ASC LIMIT 1";
                $stmt = $con->prepare($sql_9);
                $stmt->bind_param("i", $LanguageID);
                $stmt->execute();
                $result_category = $stmt->get_result();
                
                if ($result_category->num_rows > 0) {
                    $first_category_row = $result_category->fetch_assoc();
                    $first_category_id = $first_category_row['CategoriesID'];
                    
                    // تحديث حالة القسم الأول إلى 1
                    $sql_10 = "UPDATE state_categroy SET status = 1 WHERE user_id = ? AND Categroy_id = ?";
                    $stmt = $con->prepare($sql_10);
                    $stmt->bind_param("ii", $user_id, $first_category_id);
                    $stmt->execute();
                }
                $stmt->close();
            }
        } else {
            echo "No languages found.";
        }
        
        $sql_11 = "SELECT LanguageID FROM language";
        $result = $con->query($sql_11);
        if ($result->num_rows > 0) {
           while ($row = $result->fetch_assoc()) {
               $LanguageID = $row['LanguageID'];
               $sql_12 = "INSERT INTO userprogress (UserID, LangugeID) VALUES (?, ?)";
               $stmt = $con->prepare($sql_12);
               $stmt->bind_param("ii", $user_id, $LanguageID);
               $stmt->execute();
               $stmt->close();
           }
       } else {
           echo "No languages found.";
       }

        echo json_encode(["status" => "success", "message" => "Registration successful!", "user_id" => $user_id]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
    }
}


switch($_GET['m'])
{
    case 1:OTP_Sand();break;
    case 2:OTP_Auth();break;
    case 3:OTP_Auth_Registration();break;
    case 4:Registration();break;
}

?>