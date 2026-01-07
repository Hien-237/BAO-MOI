<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:admin_login.php');
}
$page='dashboard';
include('include/header.php');
?>

<!DOCTYPE html>
<html lang="en">    

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
   
    
</head>
<body>

 <div class="main">
    
   <div class="topbar">
    <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" placeholder="Nhấn enter để tìm kiếm...">
    </div>
    
    <div class="topbar-right-icons">
        <span class="fw-bold">VI</span>
        <i class="fa-regular fa-bell"></i>
        <i class="fa-regular fa-user-circle"></i>
    </div>
</div>

    <div class="stats-grid">
        <div class="stat-card bg-red">
            <h2>6.1M</h2>
            <p>Lượt truy cập</p>
        </div>
        
        <div class="stat-card bg-blue">
            <h2>2.5K</h2>
            <p>Bài viết</p>
        </div>
        
        <div class="stat-card bg-pink">
            <h2>200K</h2>
            <p>Bình luận</p>
        </div>
        
        <div class="stat-card bg-orange">
            <h2>2.8M</h2>
            <p>Tài khoản</p>
        </div>
    </div>

    <div class="content-grid">
        <div class="chart-box">
            <h5 class="fw-bold mb-4">Xu hướng truy cập</h5>
            <div class="d-flex align-items-end justify-content-around" style="height: 200px; border-bottom: 1px solid #eee;">
                <div style="width: 40px; height: 60%; background: #5c54e6; border-radius: 5px 5px 0 0;"></div>
                <div style="width: 40px; height: 80%; background: #5c54e6; border-radius: 5px 5px 0 0;"></div>
                <div style="width: 40px; height: 40%; background: #5c54e6; border-radius: 5px 5px 0 0;"></div>
                <div style="width: 40px; height: 90%; background: #5c54e6; border-radius: 5px 5px 0 0;"></div>
                <div style="width: 40px; height: 50%; background: #5c54e6; border-radius: 5px 5px 0 0;"></div>
            </div>
        </div>

        <div class="list-box">
            <h5 class="fw-bold mb-4">Danh Mục hàng đầu</h5>
            <ul class="list-unstyled">
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Thời sự</span> <span class="fw-bold text-secondary">808k</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Bất động sản</span> <span class="fw-bold text-secondary">777k</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Công nghệ</span> <span class="fw-bold text-secondary">760k</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Đời sống</span> <span class="fw-bold text-secondary">621k</span>
                </li>
                <li class="d-flex justify-content-between py-2">
                    <span>Văn hóa</span> <span class="fw-bold text-secondary">600k</span>
                </li>
            </ul>
        </div>
    </div>

</div>
</div>

</body>

</html>
 <style>
    
    /* 1. Đẩy toàn bộ nội dung lên sát phía trên */
    .main {
        margin-left: 244px; 
        width: calc(100% - 240px);
        padding: 10px 30px; /* Giảm padding-top xuống còn 10px để đẩy lên cao */
        background-color: #f8f9fa;
        min-height: 100vh;
        box-sizing: border-box;
        margin-top: -25%; /* Đảm bảo không có margin phía trên */
    }

    /* 2. Căn chỉnh lại Topbar và các Icon */
    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        padding: 12px 25px; /* Thu nhỏ padding dọc để đẩy lên cao hơn */
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px; /* Giảm khoảng cách với hàng stat-card */
        width: 100%;
    }

    .topbar-right-icons {
        display: flex;
        align-items: center;
        gap: 25px; 
    }

    .topbar-right-icons i, 
    .topbar-right-icons span {
        cursor: pointer;
        color: #555;
        font-size: 1.1rem;
        transition: 0.3s;
    }

    .topbar-right-icons i:hover {
        color: #2e86de; /
    }
    .search-box {
        flex-grow: 1;
        max-width: 450px;
        position: relative;
    }

    
    .search-box {
        flex-grow: 1;
        max-width: 400px; 
        position: relative;
    }

    .search-box input {
        width: 100%;
        border: 1px solid #eee;
        padding: 10px 15px 10px 40px;
        border-radius: 8px;
        background: #f8f9fa;
        outline: none;
    }

    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }

    
    .stats-grid {
        display: grid;
        /* Chia 4 cột đều nhau, chiếm toàn bộ chiều ngang */
        grid-template-columns: repeat(4, 1fr); 
        gap: 20px;
        width: 100%;
        margin-bottom: 25px;
    }

    .stat-card {
        border-radius: 12px;
        padding: 25px 15px;
        color: #fff;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        width: 100%; /* Đảm bảo thẻ con chiếm hết ô lưới */
    }

    .stat-card h2 { font-size: 2.2rem; font-weight: 700; margin: 0; }
    .stat-card p { margin-top: 5px; font-size: 0.95rem; opacity: 0.95; }

    /* MÀU SẮC */
    .bg-red { background: linear-gradient(135deg, #ff6b6b, #ee5253); }
    .bg-blue { background: linear-gradient(135deg, #48dbfb, #2e86de); }
    .bg-pink { background: linear-gradient(135deg, #ff9ff3, #f368e0); }
    .bg-orange { background: linear-gradient(135deg, #feca57, #ff9f43); }

    /* 4. PHẦN DƯỚI (BIỂU ĐỒ & DANH MỤC) */
    .content-grid {
        display: grid;
        grid-template-columns: 2.5fr 1fr; /* Biểu đồ rộng gấp 2.5 lần danh mục */
        gap: 20px;
        width: 100%;
    }

    .chart-box, .list-box {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        height: 100%;
    }

    /* RESPONSIVE (Dành cho màn hình nhỏ) */
    @media (max-width: 1200px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); } /* 2 cột */
    }
    @media (max-width: 768px) {
        .main { margin-left: 0; width: 100%; padding: 15px; }
        .stats-grid { grid-template-columns: 1fr; } /* 1 cột */
        .content-grid { grid-template-columns: 1fr; }
        .topbar { flex-direction: column; gap: 10px; align-items: flex-start; }
        .search-box { width: 100%; max-width: 100%; }
    }
</style>