<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:login.php');
}
$page='account';
include('./include/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý tài khoản</title>
    <link rel="stylesheet" href="./CSS/accout.css">
</head>
<body>
    
     <main class="main-content">
            <h2>Quản lý tài khoản</h2>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên đăng nhập</th>
                            <th>Email</th>
                            <th>Số Điện Thoại</th>
                            <th>Thiết bị</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#7421</td>
                            <td>gacon52</td>
                            <td>vanson21@gmail.com</td>
                            <td>0901151999</td>
                            <td>iphone 11 pro</td>
                            <td class="actions">
                                <i class="fa-solid fa-trash btn-delete"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>