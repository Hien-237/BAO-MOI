<?php
include('./db/connection.php');

// Lấy slug 
$cat = $_GET['cat'] ?? '';
$cat_safe = mysqli_real_escape_string($conn, $cat); // bảo mật


$sql = "
    SELECT news.*, categories.categories_name 
    FROM news
    INNER JOIN categories ON news.categories = categories.categories_name
    WHERE categories.slug = '$cat_safe'
    ORDER BY news.id DESC  
"; // Lấy tất cả bài viết trong danh mục có slug tương ứng
// Sắp xếp theo id giảm dần để bài mới nhất hiện lên trước


$result = mysqli_query($conn, $sql);

if(!$result){
    die('Lỗi SQL: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo Mới - Tin tức 24h</title>
    <link rel="stylesheet" href="./CSS/index.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<!-- ================== LOGO ================== -->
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
<!-- ================== MENU ================== -->

<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="nav-item <?= !isset($_GET['cat']) ? 'active' : '' ?> home-icon">🏠</a>
        
        <?php
        // Danh sách các danh mục để chạy vòng lặp 
        $menu_items = [
            'chinh-tri' => 'Chính trị',
            'kinh-te' => 'Kinh tế',
            'doi-song' => 'Đời sống',
            'van-hoa' => 'Văn hóa',
            'the-gioi' => 'Thế giới',
            'du-lich' => 'Du lịch',
            'the-thao' => 'Thể thao',
            'giao-duc' => 'Giáo dục',
            'phap-luat' => 'Pháp luật'
        ];

        foreach ($menu_items as $slug => $name): 
            // Nếu slug trên URL trùng với slug menu này thì thêm class active
            $active_class = ($cat == $slug) ? 'active' : '';
        ?>
            <a href="categories.php?cat=<?= $slug ?>" class="nav-item <?= $active_class ?>">
                <?= $name ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
<div class="main-container">
    <?php

$result = mysqli_query($conn, $sql);

// Lấy dữ liệu của hàng đầu tiên để biết tên danh mục
$first_row = mysqli_fetch_assoc($result);
$display_name = $first_row ? $first_row['categories_name'] : "Danh mục";

mysqli_data_seek($result, 0); 
?>

<section class="article-content">
    <h1 class="article-title" style="font-size: 32px; font-weight: bold; margin-bottom: 20px;">
        <?= htmlspecialchars($display_name) ?>
    </h1>
      
    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <article class="post-item">
                <div class="article-image">
                    <img src="images/<?= $row['thumbnail'] ?>" onerror="this.src='https://via.placeholder.com/300x200?text=Loi+Anh'">
                </div>
                <div class="article-info">
                    <h1>
    <a href="single_page.php?single=<?= $row['id'] ?>">
        <?= htmlspecialchars($row['title']) ?>
    </a>
</h1>
                   <p class="article-text">
    <?php 
    
        $short_desc = mb_substr(strip_tags($row['description']), 0, 150, 'UTF-8');
        echo htmlspecialchars($short_desc) . '...'; 
    ?>
    <a href="single_page.php?single=<?= $row['id'] ?>" class="read-more-link" style="color: #1FD4D4;">Đọc thêm</a>
</p>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert">Chưa có bài viết nào trong danh mục này.</div>
    <?php endif; ?>
</section>

    <aside class="sidebar">
    <h3 class="sidebar-title">Tin liên quan</h3>
    <?php
    $side_res = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC LIMIT 5");
    while($s = mysqli_fetch_assoc($side_res)): ?>
        <div class="related-post-card" style="display: flex; gap: 10px; margin-bottom: 15px;">
            <a href="single_page.php?single=<?= $s['id'] ?>">
                <img src="images/<?= $s['thumbnail'] ?>" width="80" height="60" style="object-fit: cover; border-radius: 4px;">
            </a>
            
            <a href="single_page.php?single=<?= $s['id'] ?>" style="font-size: 14px; line-height: 1.4; display: block;">
                <?= htmlspecialchars($s['title']) ?>
            </a>
        </div>
    <?php endwhile; ?>
</aside>
</div>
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
<style>
    /* ===== TỐI ƯU RESPONSIVE MOBILE===== */
@media (max-width: 768px) {
    
  
    .navbar-container {
        display: flex !important;
        flex-wrap: nowrap !important; 
        overflow-x: auto !important;  
        padding: 5px 10px !important;
        gap: 5px !important;
        -webkit-overflow-scrolling: touch; 
    }

    .nav-item {
        padding: 10px 15px !important;
        white-space: nowrap !important; /* Không cho chữ nhảy xuống dòng */
        flex: 0 0 auto !important;     /* Giữ nguyên độ rộng thực của chữ */
    }

    
    .navbar-container::-webkit-scrollbar {
        display: none;
    }

    
    .post-item {
        flex-direction: column !important; /* Ảnh trên, chữ dưới */
        gap: 15px !important;
    }

    .article-image {
        flex: 0 0 auto !important; /* Bỏ cố định 250px */
        width: 100% !important;    /* Ảnh rộng hết màn hình */
    }

    .article-image img {
        width: 100% !important;
        height: 200px !important;  /* Tăng chiều cao ảnh cho cân đối */
        object-fit: cover;
    }


    .post-item .post-content {
        width: 100% !important;
    }

    .post-item h3 {
        font-size: 18px !important;
        margin-bottom: 8px;
    }
}
</style>
