<?php
include 'db/connection.php';
$id=$_GET['del'];
$query=mysqli_query($conn,"delete from categories where id='$id'");
if ($query) {
    echo "<script> alert('category deleted ')</script>";
     echo "<script>window.location='http://localhost/baomoi/news.php' ;</script>";
}else{
    echo "Please Try Again ";
}
?>