
<?php
session_start();
// include 'db_connection.php'; // تضمين ملف الاتصال بقاعدة البيانات
include "server/coon.php";

if (isset($_POST['login'])) {
    $user_email = $_POST['users_name'];
    $password_employe = $_POST['password_users'];

    $sql = "SELECT password_employe FROM employees WHERE email_employe = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_hashed_password = $row['password_employe'];

        if (password_verify($password_employe, $stored_hashed_password)) {
            $user_email_safe = mysqli_real_escape_string($con, $user_email);

            $qu = "SELECT * FROM employees WHERE email_employe = '$user_email_safe'";
            $user = mysqli_query($con, $qu);
            if (mysqli_num_rows($user) > 0) {
                $date = mysqli_fetch_array($user);

                $name = $date['name_employe'];
                $_SESSION['name_employe'] = $name;
                $stete = $date['stete'];
                $_SESSION['stete'] = $stete;

                $modalMessage = 'تم الإرسال بنجاح سيتم تحويلك الآن';
                $modalType = 'success';
                echo '<meta http-equiv="refresh" content="2; \'view/home/home.php\' "/>';
            }
        } else {
            $modalMessage = 'اسم المستخدم أو كلمة المرور خاطئة';
            $modalType = 'danger';
        }
    } else {
        $modalMessage = 'اسم المستخدم أو كلمة المرور خاطئة';
        $modalType = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
</head>
<body>
    <div class="login-container">
        <form action="" method="POST">
            <img src="assets/img/codeTime.png" alt="صورة المستخدم">
            <h2>تسجيل الدخول</h2>
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="users_name" placeholder="أدخل بريدك الإلكتروني" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password_users" placeholder="أدخل كلمة المرور" required>
            </div>
            <button type="submit" class="login-btn" name="login">تسجيل الدخول</button>
          
        </form>
    </div>

    <!-- عرض النافذة المنبثقة عند الحاجة -->
    <script>
        $(document).ready(function() {
            <?php if (!empty($modalMessage)): ?>
                $('#resultModal').modal('show');
            <?php endif; ?>
        });
    </script>
</body>
</html>

