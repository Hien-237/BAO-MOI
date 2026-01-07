<?php
session_start();
include(__DIR__ . '/./db/connection.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Admin</title>
    <link rel="stylesheet" href="./CSS/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <form action="admin_login.php" method="post">
                <h2>Đăng Nhập Admin</h2> 
                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="username" name="email" placeholder="Nhập email ...." required  id="email">
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Nhập mật khẩu ...." required  id="pwd">
                </div>
                <div class="button-wrapper">
                    <button type="submit" name="submit" class="btn-login"  value="login">Đăng nhập</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


<?php
/* Nếu đã đăng nhập thì không cho vào lại */

/* Xử lý khi submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $login_input = trim($_POST['email'] ?? '');
    $password = trim(string: $_POST['password'] ?? '');

    /* Kiểm tra rỗng */
    if ($email === '' || $password === '') {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
    } else {

        /* Prepared Statement chống SQL Injection */
        $stmt = $conn->prepare("SELECT * FROM admin_login WHERE email = ? ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();

            /* Kiểm tra mật khẩu */
            if ($password === $row['password']) {
                 $_SESSION['name'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['admin_id'] = $row['id'];

                header('Location: AddNews.php');
                exit();

            } else {
                echo "<script>alert('Sai mật khẩu');</script>";
            }

        } else {
            echo "<script>alert('Email không tồn tại');</script>";
        }

        $stmt->close();
    }
}
?>

