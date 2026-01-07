<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:admin_login.php');
}
$page='commment';
include('include/header.php');
?>
<body>
    <style>* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background-color: #f4f7f6;
}

.container {
    display: flex;
    min-height: 100vh;
}



/* MAIN CONTENT */
.main-content {
    flex: 1;
    padding: 40px;
}

.main-content h2 {
    margin-bottom: 30px;
    font-size: 1.8rem;
}

/* TABLE STYLING */
.table-container {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    color: #888;
    font-weight: 500;
    padding: 15px;
    border-bottom: 1px solid #eee;
}

td {
    padding: 20px 15px;
    font-size: 0.85rem;
    color: #333;
    border-bottom: 1px solid #f9f9f9;
}

.content-cell {
    max-width: 250px;
    color: #666;
}

/* STATUS TAGS */
.status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
}

.status.approved {
    background-color: #d1fae5;
    color: #10b981;
}

.status.pending {
    background-color: #fef3c7;
    color: #f59e0b;
}

/* ACTION BUTTON */
.btn-delete {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    font-size: 1rem;
}
</style>
   

    <main class="main-content">
        <h2>Quản lý bình luận</h2>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Người Gửi</th>
                        <th>Nội Dung</th>
                        <th>Bài Viết</th>
                        <th>Trạng Thái</th>
                        <th>Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#293624</td>
                        <td>Phi_nguyen</td>
                        <td class="content-cell">Bài viết này rất hay và chi tiết, tôi đã học hỏi được nhiều điều.</td>
                        <td>Khởi động dự án mới trong năm 2026</td>
                        <td><span class="status approved">Đã duyệt</span></td>
                        <td><button class="btn-delete"><i class="fa fa-trash"></i></button></td>
                    </tr>
                    <tr>
                        <td>#253245</td>
                        <td>Nguyen Van</td>
                        <td class="content-cell">Cần phân tích thêm các vùng ở ngoại ô</td>
                        <td>Thị trường bất động sản 2026</td>
                        <td><span class="status pending">Chờ duyệt</span></td>
                        <td><button class="btn-delete"><i class="fa fa-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>