<?php
include('./db/connection.php');

// Lấy từ khóa từ URL
$keyword = isset($_GET['query']) ? mysqli_real_escape_string($conn, $_GET['query']) : '';

// Truy vấn bài viết theo từ khóa
$sql = "SELECT * FROM news WHERE title LIKE '%$keyword%' OR description LIKE '%$keyword%' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm: <?= htmlspecialchars($keyword) ?></title>
    <link rel="stylesheet" href="./CSS/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="top-logo">
    <div class="logo">
        <span class="logo-text">Báo Mới</span><span class="logo-dot">.com</span>
    </div>
</div>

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
        <a href="index.php" class="nav-item home-icon">🏠</a>
        
        <?php
        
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

        foreach ($menu_items as $slug => $name): ?>
            <a href="categories.php?cat=<?= $slug ?>" class="nav-item">
                <?= $name ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>

<div class="main-container">
    <main class="content-area">
        <div class="search-info" style="margin-bottom: 20px;">
            <h2 style="border-left: 5px solid #1FD4D4; padding-left: 15px;">
                Kết quả tìm kiếm cho: "<?= htmlspecialchars($keyword) ?>"
            </h2>
            <p style="color: #666; margin-top: 5px;">Tìm thấy <?= $count ?> kết quả phù hợp.</p>
        </div>

        <?php if($count > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <article class="post-item" style="border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px;">
                <div class="article-image">
                    <img src="images/<?= $row['thumbnail'] ?>" 
                         onerror="this.src='https://via.placeholder.com/300x200?text=Loi+Anh'"
                         style="border-radius: 8px;">
                </div>
                <div class="article-info">
                    <h1>
                        <a href="single_page.php?single=<?= $row['id'] ?>">
                            <?= htmlspecialchars($row['title']) ?>
                        </a>
                    </h1>
                    <p class="article-text">
                        <?= mb_substr(strip_tags($row['description']), 0, 250, 'UTF-8') ?>...
                        <a href="single_page.php?single=<?= $row['id'] ?>" style="color: #1FD4D4;">Đọc thêm</a>
                    </p>
                </div>
            </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert" style="padding: 20px; background: #fff; border-radius: 8px; text-align: center;">
                Rất tiếc, không tìm thấy bài viết nào phù hợp với từ khóa của bạn.
            </div>
        <?php endif; ?>
    </main>

    <aside class="sidebar">
        <h3 class="sidebar-title">Tin liên quan</h3>
        <?php
        $side_res = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC LIMIT 5");
        while($s = mysqli_fetch_assoc($side_res)): ?>
            <div class="related-post-card" style="display: flex; gap: 10px; margin-bottom: 15px;">
                <img src="images/<?= $s['thumbnail'] ?>" width="80" height="60" style="object-fit: cover; border-radius: 4px;">
                <a href="single_page.php?single=<?= $s['id'] ?>" style="font-size: 14px; line-height: 1.4;">
                    <?= htmlspecialchars($s['title']) ?>
                </a>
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
<style>
    /* Container */
.search-box {
    flex: 1;
    max-width: 450px; /*  độ rộng */
    margin: 0 20px;
}

.search-form {
    position: relative;
    display: flex;
    align-items: center;
    background: #f1f3f4; /* Màu nền xám nhạt hiện đại */
    border-radius: 50px; /* Bo tròn hoàn toàn */
    padding: 5px 15px;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

/* Icon kính lúp */
.search-icon {
    color: #5f6368;
    margin-right: 10px;
    font-size: 14px;
}

/* Ô nhập liệu */
.search-input {
    border: none;
    background: transparent;
    outline: none;
    width: 100%;
    padding: 8px 0;
    font-size: 15px;
    color: #3c4043;
}

/* Nút tìm kiếm bên trong */
.search-btn {
    background: #1FD4D4; 
    color: white;
    border: none;
    padding: 6px 18px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
    transition: 0.3s;
    margin-left: 10px;
    opacity: 0; /* Ẩn nút đi, chỉ hiện khi focus */
    transform: translateX(10px);
}

/* HIỆU ỨNG KHI CLICK VÀO (FOCUS) */
.search-form:focus-within {
    background: #fff;
    box-shadow: 0 1px 6px rgba(32,33,36,0.28);
    border-color: #1FD4D4;
}

.search-form:focus-within .search-btn {
    opacity: 1;
    transform: translateX(0);
}

.search-input::placeholder {
    color: #80868b;
    font-style: italic;
}
</style>
</html>