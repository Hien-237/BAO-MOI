<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:login.php');
}
$page='user';
include('./include/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="./CSS/usermn.css">
</head>
<body>
    <div class="container">
     

        <main class="main-content">
            <h2>Quản lý người dùng</h2>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tên tài khoản</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Phân quyền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>hien</td>
                            <td>hien123@gmail.com</td>
                            <td>0908000001</td>
                            <td>admin</td>
                            <td class="actions">
                                <i class="fa fa-edit btn-edit" title="Sửa"></i>
                                <i class="fa fa-trash btn-delete" title="Xóa"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>