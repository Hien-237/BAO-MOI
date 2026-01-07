<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:admin_login.php');
}
$page='category';
include('include/header.php');
?>

  <!-- MAIN -->
    <main class="main">
        <h2>Quản lý danh mục</h2>

        <!-- ADD CATEGORY -->
        <div class="card">
            <h4 class="add-title">Thêm danh mục mới</h4>
            <form action="" method="post" name="categoriesform" onsubmit="return validateform()">
                <div class="add-box">
                    <input type="text"  placeholder=" Danh mục"  name="categories" class="form-control"  id="email">
                    <!-- <button class="btn-add">Thêm</button> -->
                    <input type="submit" name="submit" class="btn-add"  value="Thêm">
                </div>
            </form>
            <script>

    function validateform(){
        var x = document.forms['categoriesform'] ['categories'].value;
        if (x=="") {
            alert('Danh mục phải được điền!');
            return false
        }

    }
   </script>
        </div>

        <?php
        include('./db/connection.php');

        if (isset($_POST['submit'])) {
            $categories_name = $_POST['categories'];

            $check = mysqli_query($conn, "SELECT * FROM categories WHERE categories_name='$categories_name'");

            if (mysqli_num_rows($check) > 0) {
                echo "<script> alert('Tên danh mục đã tồn tại!')</script>";
                exit();
            }

            $query = mysqli_query($conn, "INSERT INTO categories(categories_name, date) VALUES('$categories_name', NOW())");

            if ($query) {
                echo "<script> alert('Thêm danh mục thành công!')</script>";
            } else {
                echo "<script> alert('Vui lòng thử lại!')</script>";
            }
        }
        ?>

        <!-- CATEGORY LIST -->
        <div class="card">
            <h4>Danh sách danh mục</h4>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ngày đăng</th>
                        <th>Tên danh mục</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include('db/connection.php');
                    $query = mysqli_query($conn, "SELECT * FROM categories");
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['date'];?></td>
                        <td><?php echo $row['categories_name'];?></td>
                        <td class="actions">
                            <i class="fa fa-pen edit"></i>
                            <i class="fa fa-trash delete"></i>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>


<?php
include('include/footer.php')
?>

<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background: #f4f4f4;
}


/* MAIN */
.main {
    flex: 1;
    padding: 30px 40px;
}

/* CARD */
.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

/* ADD CATEGORY */
.add-title {
    color: #2b36ff;
    margin-bottom: 10px;
}

.add-box {
    display: flex;
    gap: 10px;
}

.add-box input {
    flex: 1;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.btn-add {
    background: #2b36ff;
    color: #fff;
    border: none;
    padding: 8px 20px;
    border-radius: 6px;
    cursor: pointer;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px;
    text-align: left;
}

thead {
    background: #f5f6fa;
}

tbody tr {
    border-bottom: 1px solid #eee;
}

.actions i {
    margin-right: 12px;
    cursor: pointer;
}

.edit {
    color: #2b36ff;
}

.delete {
    color: red;
}

</style>