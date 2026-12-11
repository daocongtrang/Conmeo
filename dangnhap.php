<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dangnhap.css">
    <title>Document</title>
</head>
<body>
    <h1>PHẦN MỀM QUẢN LÝ THUÊ PHÒNG CHO KHÁCH SẠN</h1>
    <p>Vui lòng đăng nhập vào hệ thống để có thể sử dụng</p>
    <form action="" method="post" class="con">
        <section>
        Tài Khoản<input type="text"  name="taikhoan" value="" class="fix"><br>
        Mật Khẩu<input type="text" name="matkhau" value="" class="fix"><br>
        </section>
        <input type="submit" name="dangnhap" value="Đăng Nhập" class="buton">
        <input type="submit" name="thoat" value="Thoát" class="buton1">
       
    </form>
</body>
</html>
<?php
 $servername="localhost";
 $username="root";
 $password="";
 $databasename="quanlykhachsan";
 $conn=mysqli_connect($servername,$username,$password,$databasename);
 if(!$conn)
    {
        die(" lỗi kết nối");
        exit();
    }
if($_SERVER["REQUEST_METHOD"]=="POST")
    {
       if(isset($_POST['dangnhap'])) 
        {
            if(empty($_POST['taikhoan'])||empty($_POST['matkhau']))
                {
                    echo"không được để trống ô đăng nhập và mật khẩu";
                }
            else
                {
                    if(isset($_POST['taikhoan']))
                        {
                            $taikhoan=$_POST['taikhoan'];
                        } 
                    if(isset($_POST['matkhau']))
                        {
                            $matkhau=$_POST['matkhau'];
                        }                     
                    $sql = "SELECT * FROM `tai_khoan` WHERE `Ten_dang_nhap` = '$taikhoan' AND `Matkhau` = '$matkhau'";
                    $result=mysqli_query($conn,$sql);
                    if(mysqli_num_rows($result)>0)
                        {
                            header("location:quanlykhachhang.php");
                            exit();
                        }
                    else{
                        echo" sai tai khoan hoac mat khau";
                    }    
                  
                }    
        }
    }    
    mysqli_close($conn);
?>