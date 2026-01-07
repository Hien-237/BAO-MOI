<?php
session_start();
error_reporting(0);
if($_SESSION['email']==true){

}else{
    header('location:admin_login.php');
}
$page='news';
include('./include/header.php');
   
?>


<div style="width:85% ;margin-left: 17%; margin-top:-26% ; ">
       <ul class="breadcrumb">
          <li class="breadcrumb-item active"><a href="dashboard.php">Trang chủ</a></li>

          <li class="breadcrumb-item active">Bài viết</li>
        </ul>
        </div>

        <div style="width:70%; margin-left: 20%; margin-top:-20%;">
          <div class="text-right">
            <a class="btn btn-primary" href="AddNews.php"> Thêm</a>

        </div>
      <table class="table table-bordered">
        
        <tr>
            <th>Id</th>
            <th>Tiêu đề </th>
            <th>Mô tả</th>
            <th>ngày</th>
            <th>Danh mục</th>
            <th>Ảnh</th>
             <th>Admin</th>
            <th>Chỉnh sửa</th>
            <th>Xóa</th>
        </tr>
        <?php
        include('db/connection.php') ;
        $page=$_GET['page'];

        if ($page=="" || $page=="1") {
            $page1=0;  
        }
        else{
            $page1=($page*3)-3;
        }
         
        $query=mysqli_query($conn,"SELECT * FROM news LIMIT $page1,3");
        while ($row=mysqli_fetch_array($query)) {
            ?>
            <tr>
                <td ><?php echo $row['id'] ; ?></td>
                    <td ><?php echo $row['title'] ; ?></td>
                  <!-- ___________________ -->
       <td ><?php echo substr($row['description'],0,100); ?></td>

                  <td><?php echo date("F jS ,y", strtotime($row['date']));?></td>
                   <td><?php echo $row['categories']; ?></td>
                    
                    <td><img img-thumbnail src="images/<?php echo $row['thumbnail']; ?>"
                     alt="" width="100" height="70"></td>
                        <td><?php echo $row['admin'];?></td>

                     <td><a class="btn btn-info btn-sm" href="news_edit.php?edit=<?php echo $row['id'];?>">sửa</a></td>
                     <td><a class="btn btn-danger btn-sm" href="news_delete.php?del=<?php echo $row['id'];?>">xóa</a></td>
                     <td><?php echo $row['email']?></td>
                 
            </tr>   
            
              
        <?php }?>
             </table>
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a href="#" class="page-link" ><</a>
                    </li>
                    <?php

           $sql=mysqli_query($conn,"SELECT * FROM news ");
           $count=mysqli_num_rows($sql) ;
            $a=$count/3; 
             $a=ceil($a);
            for ($b=1; $b <=$a ; $b++) {
               ?> 
              
              
                <li class="page-item"><a class="page-link" href="news.php?page=<?php echo $b;?>"><?php echo $b ;?>
                </a></li>
             
    
            <?php 
            }   
        ?> 
                        <li class="page-item disabled">
                        <a href="#" class="page-link">></a>
                    </li>
            </ul>
                
          </table>
   
 </div>
<?php
include('include/footer.php');
?>
