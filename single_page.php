<?php
include('./db/connection.php');

$id = $_GET['single'] ?? 0;
$id = mysqli_real_escape_string($conn, $id);

$sql = "SELECT * FROM news WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($row['title']) ?></title>
    <link rel="stylesheet" href="./CSS/index.css">
    <style>
        
.post-item-title a {
    font-size: 20px;          /* Kích thước vừa mắt */
    font-weight: 400;         /* Độ đậm vừa phải, không quá dày */
    color: #1a1a1a !important;
    line-height: 1.4;
}

/* Nội dung mô tả và nội dung  */
.article-text, .detail-content {
    font-size: 20px;          
    font-weight: normal;      
    color: #333;            
    line-height: 2;        
    text-align: left;         
}


.detail-content strong {
    font-weight: normal;     
}
    </style>
<div class="top-logo">
    <div class="logo">
        <span class="logo-text">Báo Mới</span><span class="logo-dot">.com</span>
    </div>
</div>

<!-- ================== HEADER ================== -->
<header class="header">
          <div class="header-container">
        <div class="date-weather">
    <span>☕ <?= date("d/m/Y") ?></span>
    <span class="location-divider">|</span>
    <i class="fa-solid fa-location-dot"></i> 
    <span id="city-name">Đà Nẵng</span> 
    <span id="temp-value" class="fw-bold text-warning">24°C</span>
    
</div>

        <div class="search-box">
    <form action="search.php" method="GET" class="search-form">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="text" name="query" class="search-input" placeholder="Bạn muốn tìm gì?..." required>
        <button type="submit" class="search-btn">Tìm kiếm</button>
    </form>
</div>

        <div class="login-btn">
             <a href="user_login.php">👤 Đăng nhập</a>
        </div>
    </div>
</header>


<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="nav-item active home-icon">🏠</a>
        <a href="categories.php?cat=chinh-tri" class="nav-item">Chính trị</a>
        <a href="categories.php?cat=kinh-te" class="nav-item">Kinh tế</a>
        <a href="categories.php?cat=doi-song" class="nav-item">Đời sống</a>
        <a href="categories.php?cat=van-hoa" class="nav-item">Văn hóa</a>
        <a href="categories.php?cat=the-gioi" class="nav-item">Thế giới</a>
        <a href="categories.php?cat=du-lich" class="nav-item">Du lịch</a>
        <a href="categories.php?cat=the-thao" class="nav-item">Thể thao</a>
        <a href="categories.php?cat=giao-duc" class="nav-item">Giáo dục</a>
        <a href="categories.php?cat=phap-luat" class="nav-item">Pháp luật</a>
    </div>
</nav>


<div class="main-container">
    <main class="content-area">
        <article class="article-detail-container">
            <span class="detail-category"><?= htmlspecialchars($row['categories']) ?></span>
            <h1 class="detail-title"><?= htmlspecialchars($row['title']) ?></h1>
            <p style="color: #888; font-size: 14px;">📅 Đăng ngày: <?= date("d/m/Y", strtotime($row['date'])) ?></p>

            <img src="images/<?= $row['thumbnail'] ?>" class="detail-thumbnail" onerror="this.src='https://via.placeholder.com/800x450?text=Loi+Anh'">

            <div class="detail-content">
                <p><strong><?= htmlspecialchars($row['description']) ?></strong></p>
                <br>
                <?php if(isset($row['content'])): ?>
                    <?= nl2br(htmlspecialchars($row['content'])) ?>
                <?php else: ?>
                    <p style="color:red"><i></i></p>
                <?php endif; ?>
            </div>
        </article>
    </main>

    <aside class="sidebar">
        <h3 class="sidebar-title">Tin mới nhất</h3>
        <?php
        $side = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC LIMIT 5");
        while($s = mysqli_fetch_assoc($side)): ?>
            <div class="related-post-card" style="display: flex; gap: 10px; margin-bottom: 15px;">
                <img src="images/<?= $s['thumbnail'] ?>" width="80" height="60" style="object-fit: cover; border-radius: 4px;">
                <a href="single_page.php?single=<?= $s['id'] ?>" style="font-size: 14px;"><?= htmlspecialchars($s['title']) ?></a>
            </div>
        <?php endwhile; ?>
    </aside>
</div>

</body>
<footer class="site-footer">
    <div class="footer-top-bar"></div>

    <div class="container">
        <div class="footer-content">
            <div class="footer-col brand-col">
                <div class="footer-logo">
                    <span class="logo-red">Báo Mới</span><span class="logo-gray">.com</span>
                </div>
                <p class="license-text">
                    Giấy phép thiết lập trang thông tin điện tử tổng hợp số 123/GP-TTĐT do Sở Thông tin và Truyền thông cấp ngày 03/01/2026.
                </p>
                <p class="address">
                    <strong>Trụ sở:</strong> Đà Nẵng, Việt Nam.<br>
                    <strong>Email:</strong> hotro@baomoi.com
                </p>
            </div>

            <div class="footer-col links-col">
                <h3>Về Báo Mới</h3>
                <ul>
                    <li><a href="#">Giới thiệu</a></li>
                    <li><a href="#">Điều khoản sử dụng</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Cơ chế giải quyết khiếu nại</a></li>
                </ul>
            </div>

            <div class="footer-col links-col">
                <h3>Chuyên mục</h3>
                <ul>
                    <li><a href="#">Chính trị</a></li>
                    <li><a href="#">Kinh tế</a></li>
                    <li><a href="#">Thế giới</a></li>
                    <li><a href="#">Thể thao</a></li>
                </ul>
            </div>

            <div class="footer-col app-col">
                <h3>Tải ứng dụng</h3>
                <div class="app-buttons">
                    <a href="#" class="btn-app"><i class="fab fa-apple"></i> App Store</a>
                    <a href="#" class="btn-app"><i class="fab fa-google-play"></i> Google Play</a>
                </div>
                <div class="social-links">
                    <a href="#">Facebook</a> | <a href="#">Youtube</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; 2026 Báo Mới - Trang thông tin điện tử tổng hợp.</p>
        </div>
    </div>
</footer>
</html>