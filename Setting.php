<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:login.php');
}
$page='setting';
include('./include/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt chung</title>
    <link rel="stylesheet" href="CSS/Setting.css">
</head>
<body>
    <div class="container">

        <main class="main-content">
            <div class="header-title">
                <h2>Cài đặt chung</h2>
                <p>cài đặt thông số trang web</p>
            </div>
            
            <div class="settings-container">
                <form action="process_setting.php" method="POST" enctype="multipart/form-data">
                    <h3 class="form-section-title">Thông tin website</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tiêu Đề & slogan</label>
                            <input type="text" name="site_title">
                        </div>
                        
                        <div class="form-group">
                            <label>Thông tin liên hệ</label>
                            <input type="text" name="contact_info">
                        </div>
                        
                        <div class="form-group">
                            <label>Số bài viết trên mỗi trang</label>
                            <input type="number" name="posts_per_page">
                        </div>
                        
                        <div class="form-group">
                            <label>Thay đổi địa chỉ URL</label>
                            <input type="text" name="site_url">
                        </div>
                    </div>

                    <div class="form-group logo-upload">
                        <label>Logo website</label>
                        <div class="logo-preview"></div>
                        <label for="file-upload" class="custom-file-upload">Chọn tệp</label>
                        <input id="file-upload" type="file" name="logo">
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-cancel">Hủy</button>
                        <button type="submit" class="btn-save">Lưu</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>