<?php
include('db/connection.php');

$id=$_GET['del'];
$query = mysqli_query($conn,"DELETE FROM news WHERE id='$id'");
if ($query) {
     echo "<script> alert('Bài viết đã xóa thành công! ')</script>";
     echo "<script>window.location='http://localhost/baomoi/news.php' ;</script>";
}else{
    echo "Vui lòng thử lại! ";
}
?>
