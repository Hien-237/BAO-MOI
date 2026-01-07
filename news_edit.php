<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:admin_login.php');
}
$page ='edit' ;
include('include/header.php');
?>

<?php 
  include('./db/connection.php');

  $id=$_GET['edit'];
  $query=mysqli_query($conn,"SELECT * FROM news WHERE id='$id'");
  while ($row=mysqli_fetch_array($query)) {
    $id=$row['id'];
     $title=$row['title'];
      $description=$row['description'];
       $date=$row['date'];
        $thumbnail=$row['thumbnail'];
         $categories=$row['categories'];  
  }
?>

<div >
        <ul class="breadcrumb">
              <li class="breadcrumb-items active"><a href="news.php">Trang chủ </a>/</li>
                 <li class="breadcrumb-items active"><a href="news.php">Bài viết </a>/</li>
              <li class="breadcrumb-items active">Cập nhật</li>
        </ul>
    </div>
<div style="width:50% ;margin-left: 20%;margin-top: -23% ;">
    
      <!-- đường dẫn  -->
    <form action="news_edit.php"  method="post"  enctype="multipart/form-data"
     name="categoriesform" onsubmit=" return fvalidateform()">
        <h1> Cập nhật bài viết</h1>
        <hr>
  <div class="form-group">
    <label for="email">Title:</label>
    <input type="text" value="<?php echo $title; ?>" placeholder="tiêu đề....."  name="title" class="form-control" id="email">
   </div>
   <div class="form-group">
           <label for="comment">Mô tả:</label>
          <textarea class="form-control" 
           placeholder="Mô tả..."  
           rows="5" 
           name="description" 
           id="comment">
           <?php echo $description ;?>
             </textarea>
     </div>
     <div class="form-group">
    <label for="email">Ngày:</label>
    <input type="date"  value="<?php echo $date;?>" name="date" class="form-control" id="email">
   </div>

        <div class="form-group">
    <label for="email">Ảnh:</label>
    <input type="file" value="<?php echo $thumbnail; ?>" name="thumbnail"
     class="form-control img-thumbnail" id="email">
     <img class="img img-thumbnail" src="images/<?php echo $thumbnail ;?>" alt=""  width="250"
     height="200">
   </div>
        
         
    <input type="hidden" name="id" value="<?php echo $_GET['edit'] ;?>">
           <div class="form-group">
    <label for="email">Danh mục:</label>

         <select class="form-control" name="category">
             <?php  
         include('./db/connection.php');

         $query=mysqli_query($conn,"SELECT * FROM categories");

         while ($row=mysqli_fetch_array($query)) {
          
            ?>
            <option value="<?php echo $row['categories_name']?>"><?php echo  $row['categories_name'];?></option>
            
       <?php }  ?>
         </select>
   </div>

           <input type="submit" name="submit" class="btn btn-primary" value="Lưu thay đổi">
   </form>
   <script>

    function validateform(){
        var x = document.forms['categoriesform'] ['title'].value;
         var y = document.forms['categoriesform'] ['description'].value;
          var z = document.forms['categoriesform'] ['date'].value;
           var w = document.forms['categoriesform'] ['categories'].value;
        if (x=="") {
            alert('Tiêu đề phải được điền đầy đủ !');
            return false;
        }
         if (y=="") {
            alert('Phần mô tả phải được điền đầy đủ. !');
            return false;
        }
         if (y.length<10) {
            alert('Ít nhất phải điền đầy đủ phần mô tả! !');
            return false
        }
         
    }
   </script>
  

</div>
<?php
include('./include/footer.php')
?>

<?php

include('./db/connection.php');


include('./db/connection.php');
if (isset($_POST['submit'])) {
    $id=$_POST['id'];
    $title=$_POST['title'] ;
    $description=$_POST['description'] ;
     $date=$_POST['date'] ;
      $thumbnail=$_FILES['thumbnail'] ['name'] ;
       $tmp_thumbnail=$_FILES['thumbnail'] ['tmp_name'] ;
       $categories=$_POST['category'] ;
       move_uploaded_file($tmp_thumbnail,"images/$thumbnail");

       $sql = mysqli_query($conn, "UPDATE news SET title ='$title' 
                                              ,description='$description', 
                                              date='$date', 
                                              thumbnail='$thumbnail', 
                                              categories='$categories' 
                                          WHERE id='$id' ");
    if ($sql) {
        echo "<script>alert('Cập nhật bài viết thành công!!')</script>" ;
         echo "<script>window.location='http://localhost/baomoi/news.php' ;</script>";
    } else{
         echo "<script>alert('Vui lòng thử lại!!')</script>" ;
         
    }
}
?>
