<?php
session_start();

if($_SESSION['email']==true){

}else{
    header('location:login.php');
}
$page='posts';
include('./include/header.php');
?>
<div style="width:50% ;margin-left: 20%; margin-top:-10%; ">
        
    </div>
<div style="width:50% ;margin-left: 20%; margin-top: -25%; ">
    
      <!-- đường dẫn  -->
   <form action="AddNews.php" method="post" enctype="multipart/form-data" 
      name="categoryform" onsubmit="return validateform()">
        <h1> Thêm bài viết mới</h1>
        <hr>
  <div class="form-group">
    <label for="email">Tiêu đề:</label>
    <input type="text"  placeholder="Tiêu đề....."  name="title" class="form-control" id="email">
   </div>
   <div class="form-group">
           <label for="comment">Nội dung bài viết:</label>
          <textarea class="form-control" 
           placeholder="Nhập nội dung..."  
           rows="5" 
           name="description" 
           id="comment">
             </textarea>
     </div>
     <div class="form-group">
    <label for="email">Ngày đăng:</label>
    <input type="date" name="date" class="form-control" id="email">
   </div>

        <div class="form-group">
    <label for="email">Ảnh:</label>
    <input type="file" name="thumbnail" class="form-control img-thumbnail" id="email">
   </div>
        
         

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
           <div class="form-group">
            <label for="admin">Admin</label>
            <input type="text" class="form-control" disabled value="
            <?php echo $_SESSION['email'];  ?> ">
           </div>

           <input type="submit" name="submit" class="btn btn-primary" value="Thêm"
         id="email">
   </form>
   <script>
    function validateform() {
        var form = document.forms['categoryform'];
        var x = form['title'].value;
        var y = form['description'].value;
        var z = form['date'].value;
        var w = form['category'].value;

        if (x.trim() == "") {
            alert('Tiêu đề không được để trống!');
            return false;
        }
        if (y.trim() == "") {
            alert('Nội dung không được để trống!');
            return false;
        }
        if (y.length < 10) {
            alert('Nội dung phải có ít nhất 10 ký tự!');
            return false;
        }
        if (z == "") {
            alert('Vui lòng chọn ngày đăng!');
            return false;
        }
        
        return true;
    }
    </script>
  

</div>
<?php
include('include/footer.php')
?>

<?php

include('db/connection.php');
if (isset($_POST['submit'])) {
    $title=$_POST['title'] ;
    $description=$_POST['description'] ;
     $date=$_POST['date'] ;

      $thumbnail=$_FILES['thumbnail'] ['name'] ;
       $tmp_thumbnail=$_FILES['thumbnail'] ['tmp_name'] ;
       $categories=$_POST['category'] ;
       $admin=$_SESSION['email'] ;
       move_uploaded_file($tmp_thumbnail,"images/$thumbnail");
     
      $query1=mysqli_query($conn,"insert into news(title,description,date,categories,thumbnail,admin)
      values('$title','$description','$date', '$categories','$thumbnail','$admin')"); 
      if ($query1) {
        echo "<script>alert('Tin tức đã được tải lên thành công!!')</script>" ;
      }else{
        echo "<script>alert('Vui lòng thử lại!!')</script>" ;
      }
}
?>
