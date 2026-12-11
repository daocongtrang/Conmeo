<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cau1.css">
    <title>Document</title>
</head>
<body>
    <h1>PHẦN MỀM QUẢN LÝ THUÊ PHÒNG CHO KHÁCH SẠN</h1>
    <p>Vui lòng đăng nhập vào hệ thống để có thể sử dụng</p>
    <form method="post" action="">
       <section>
        <label for="taikhoan">Tài khoản</label>
        <input type ="text" name="taikhoan" value="" class="fix text"><br>
        <label for="matkhau">Mật khẩu</label>
        <input type="text" name="matkhau" value="" class="text">
        </section> 
        <section class="e" >
        <input type="submit" name="dangnhap" value="đăng nhập" class="button">
        <input type="submit" name="thoat" value="thoát" class="button">
        </section>
    </form>
      
    
</body>
</html>
<?php
  $severname="localhost";
  $username="root";
  $password="";
  $databasename="quanlykhachsan";
  $conn=mysqli_connect($severname,$username,$password,$databasename);
  $taikhoan="";
  $matkhau="";
  if(isset($_POST["dangnhap"]))
    {
         if(isset($_POST["taikhoan"]))
            {
                $taikhoan=$_POST["taikhoan"];
            }
         if(isset($_POST["matkhau"]))
            {
                $matkhau=$_POST["matkhau"];
            }   
         if(empty($_POST["taikhoan"])||empty($_POST["matkhau"]))
            {
                echo"<p>".("Vui lòng nhập đầy đủ thông tin")."</p>";
            }
        else
            {
                $sql="SELECT * from tai_khoan where Ten_dang_nhap= '$taikhoan' and Matkhau= '$matkhau'";
                $result=mysqli_query($conn,$sql);
                if(mysqli_num_rows($result)>0)
                    {
                        header("location:remakecau2..php");
                    }
                else
                    {
                        echo"<p>".("tài khoản hoặc mật khẩu sai")."</p>";
                    }    
                    mysqli_free_result($result);
            }    
    }
    mysqli_close($conn);
?>