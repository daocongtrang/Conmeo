<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="remakecau2..css">
    <title>Document</title>
</head>
<body>
    <h1>QUẢN LÝ KHÁCH HÀNG</h1>
    <section class="line">
        <p>Thông tin khách hàng</p>
        <hr>
    </section>
    <form method="post" action="">
       <section class="container">
        <div class="left">
        <label for="cmnd" class="fix">Số CMND</label>
        <input type="text" name="cmnd" value="" class="size fix"><br>
        <label for="hoten" class="fix">Họ tên</label>
        <input type="text" name="hoten" value="" class="size fix"><br>
        <label for="diachi" class="fix">Địa chỉ</label>
        <input type="text" name="diachi" value="" class="size fix">
        </div>
        <div class="right">
        <label for="gioitinh" class="fix">giới tính</label>
        <select name="gioitinh" class="size fix">
            <option value="0">Nam</option>
            <option value="1">Nữ</option>
        </select><br>
        <label for="sdt"class="fix">Số điện thoại</label>
        <input type="text" name="sdt" value="" class="size fix"><br>
        </div>
       </section>
       <section class="button">
        <input type="submit" value="Thêm" name="them" class="butt">
        <input type="submit" value="Sửa" name="sua" class="butt">
        <input type="submit" value="Xóa" name="xoa" class="butt">
        <input type="submit" value="Thoát" name="thoat"class="butt">
       </section>
       <hr >
    </form>
     <section class="line">
        <p>Danh sách khách hàng</p>
        <hr >
    </section>
</body>
</html>
<?php
 $server="localhost";
 $user="root";
 $pass="";
 $database="quanlykhachsan";
 $con=mysqli_connect($server,$user,$pass,$database);
 $cmnd="";
 $hoten="";
 $diachi="";
 $gioitinh="";
 $sdt="";
 if(!$con)
    {
        echo"Kết nối thất bại";
    }
if(isset($_POST['cmnd']))
    {
        $cmnd=$_POST['cmnd'];
    }
if(isset($_POST['hoten']))
    {
        $hoten=$_POST['hoten'];
    }
if(isset($_POST['diachi']))
    {
        $diachi=$_POST['diachi'];
    }
if(isset($_POST['gioitinh']))
    {
        $gioitinh=$_POST['gioitinh'];
    }   
if(isset($_POST['sdt']))
    {
        $sdt=$_POST['sdt'];
    }
if(isset($_POST['them']))
    {
        if(empty($cmnd)||empty($hoten)||empty($diachi)||$gioitinh == ''||empty($sdt))
            {
                echo "vui lòng nhập đầy đủ thông tin";
            }
        else
            {
                $sql_insert="INSERT INTO `khach_hang`(`So_cmnd`, `Hoten`, `Diachi`, `Gioitinh`, `Sdt`) VALUES ('$cmnd','$hoten','$diachi','$gioitinh','$sdt')";
                mysqli_query($con,$sql_insert);
                $sql="SELECT * FROM `khach_hang` ";
                $result= mysqli_query($con,$sql);
                if(mysqli_num_rows($result)>0)
                    {
                        echo "<table border='1'class='tbl'>";
                         echo "<tr>";
                                echo "<th>Số CMND</th><th>Họ tên</th><th>Địa chỉ</th><th>giới tính</th><th>Số điện thoại</th>";
                                echo "</tr>";
                        while($row=mysqli_fetch_assoc($result))
                            {
                               echo "<tr>"; 
                               echo "<td>".($row['So_cmnd'])."</td>";
                               echo "<td>".($row['Hoten'])."</td>";
                               echo "<td>".($row['Diachi'])."</td>";
                               echo "<td>".($row['Gioitinh'])."</td>";
                               echo "<td>".($row['Sdt'])."</td>";
                               echo "</tr>";
                            }
                            echo "</table>";
                            //sqli_free_result($result);
                    } 
                else
                    {
                        echo "không có dữ liệu";
                    }         
            }    
    }
    if(isset($_POST['sua']))
        {
            $update=[];
            if(!empty($cmnd))
                {
                    $update[]="So_cmnd ='$cmnd'";
                }
            if(!empty($hoten))
                {
                    $update[]="Hoten ='$hoten'";
                }
            if(!empty($diachi))
                {
                    $update[]="Diachi ='$diachi'";
                } 
            if($gioitinh!='')
                {
                    $update[]="Gioitinh ='$gioitinh'";
                }
            if(!empty($sdt))
                {
                    $update[]="Sdt ='$sdt'";
                }
            $sql_update="UPDATE `khach_hang` SET " .implode(",",$update)." WHERE `So_cmnd`='$cmnd'"; 
             mysqli_query($con,$sql_update);
            $sql="SELECT * FROM `khach_hang` ";
                $result= mysqli_query($con,$sql);
                if(mysqli_num_rows($result)>0)
                    {
                        echo "<table border='1' class='tbl'>";
                         echo "<tr>";
                                echo "<th>Số CMND</th><th>Họ tên</th><th>Địa chỉ</th><th>giới tính</th><th>Số điện thoại</th>";
                                echo "</tr>";
                        while($row=mysqli_fetch_assoc($result))
                            {
                               echo "<tr>"; 
                               echo "<td>".($row['So_cmnd'])."</td>";
                               echo "<td>".($row['Hoten'])."</td>";
                               echo "<td>".($row['Diachi'])."</td>";
                               echo "<td>".($row['Gioitinh'])."</td>";
                               echo "<td>".($row['Sdt'])."</td>";
                               echo "</tr>";
                            }
                            echo "</table>";
                            //sqli_free_result($result);
                    } 
                else
                    {
                        echo "không có dữ liệu";
                    }         
        }  
    if(isset($_POST['xoa']))
        {
            if(empty($cmnd))
                {
                    echo " vui lòng nhập cmnd để xóa";
                }
            else
                {
                    $sql_delete="DELETE FROM `khach_hang` WHERE `So_cmnd`='$cmnd' OR `Hoten`='$hoten' ";
                   mysqli_query($con,$sql_delete);
                    $sql="SELECT * FROM `khach_hang` ";
                $result= mysqli_query($con,$sql);
                if(mysqli_num_rows($result)>0)
                    {
                        echo "<table border='1' class='tbl'>";
                         echo "<tr>";
                                echo "<th>Số CMND</th><th>Họ tên</th><th>Địa chỉ</th><th>giới tính</th><th>Số điện thoại</th>";
                                echo "</tr>";
                        while($row=mysqli_fetch_assoc($result))
                            {
                               echo "<tr>"; 
                               echo "<td>".($row['So_cmnd'])."</td>";
                               echo "<td>".($row['Hoten'])."</td>";
                               echo "<td>".($row['Diachi'])."</td>";
                               echo "<td>".($row['Gioitinh'])."</td>";
                               echo "<td>".($row['Sdt'])."</td>";
                               echo "</tr>";
                            }
                            echo "</table>";
                            //sqli_free_result($result);
                    } 
                else
                    {
                        echo "không có dữ liệu";
                    }                
                }    
        }    
    if(isset($_POST['thoat']))
        {
            header("location:cau1.php");
        }
    mysqli_close($con);            
?>