<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
     <input type="text" name="cccd" value="">
       <select>
        <option value="nam">Nam</option>
        <option value="nu">Nữ</option>
     </select><br>
     <input type="text" name="hoten" value="">
     <input type="text" name="sdt" value=""><br>
     <input type="text" name="diachi" value=""><br>
     <input type="submit" name="them" value="thêm">
     <input type="submit" name="sua" value="sửa">
     <input type="submit" name="xoa" value="xóa">
     <input type="submit" name="thoat" value="thoát">
    </form>
</body>
</html>
<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "quanlykhachsan";
$conn = mysqli_connect($server, $user, $password, $database);

$cccd = "";
$gioitinh = "";
$hoten = "";
$sdt = "";
$diachi = "";
$sql_select = "SELECT * FROM `khach_hang`";
if (!$conn) {
    die("lỗi không kết nối" . mysqli_connect_error());
} else {
    if (isset($_POST['cccd'])) {
        $cccd = $_POST['cccd'];
    }
    if (isset($_POST['gioitinh'])) {
        $gioitinh = $_POST['gioitinh'];
    }
    if (isset($_POST['diachi'])) {
        $diachi = $_POST['diachi'];
    }
    if (isset($_POST['hoten'])) {
        $hoten = $_POST['hoten'];
    }
    if (isset($_POST['sdt'])) {
        $sdt = $_POST['sdt'];
    }

    if (isset($_POST['them'])) {
        if (empty($_POST['cccd']) || empty($_POST['hoten']) || empty($_POST['gioitinh']) || empty($_POST['sdt']) || empty($_POST['diachi'])) {
            echo("vui lòng nhập đầy đủ thông tin");
        } else {
            $sql_insert = "INSERT INTO `khach_hang`(`So_cmnd`, `Hoten`, `Diachi`, `Gioitinh`, `Sdt`) VALUES ('$cccd','$hoten','$diachi','$gioitinh','$sdt')";
            $result_insert = mysqli_query($conn, $sql_insert);

            if ($result_insert) {
                
                $result_select = mysqli_query($conn, $sql_select);

                if ($result_select && mysqli_num_rows($result_select) > 0) {
                    echo "<table border='1'>";
                    echo "<tr><th>Số CMND</th><th>giới tính</th><th>họ tên</th><th>địa chỉ</th><th>số điện thoại</th></tr>";
                    while ($row = mysqli_fetch_array($result_select)) {
                        echo "<tr>";
                        echo "<td>" . ($row['So_cmnd']) . "</td>";
                        echo "<td>" . ($row['Gioitinh']) . "</td>";
                        echo "<td>" . ($row['Hoten']) . "</td>";
                        echo "<td>" . ($row['Diachi']) . "</td>";
                        echo "<td>" . ($row['Sdt']) . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                    mysqli_free_result($result_select);
                }
            } else {
                echo "Lỗi thêm dữ liệu: " . mysqli_error($conn);
            }
        }
    }
    if(isset($_POST['sua']))
        {
             if (empty($_POST['cccd']) || empty($_POST['hoten']) || empty($_POST['gioitinh']) || empty($_POST['sdt']) || empty($_POST['diachi'])) {
                 echo("vui lòng nhập đầy đủ thông tin");
               }
            else
                {
                    $sql_update="UPDATE `khach_hang` SET `So_cmnd`='$cccd',`Hoten`='$hoten',`Diachi`='$diachi',`Gioitinh`='$gioitinh',`Sdt`='$sdt' where `So_cmnd`='$cccd' ";
                    $result_update= mysqli_query($conn,$sql_update);
                    if($result_update)
                        {
                            echo("cập nhật thành công");
                        }
                          $result_select = mysqli_query($conn, $sql_select);

                    if(mysqli_num_rows($result_select)>0)
                        {
                             echo "<table border='1'>";
                    echo "<tr><th>Số CMND</th><th>giới tính</th><th>họ tên</th><th>địa chỉ</th><th>số điện thoại</th></tr>";
                            while($row=mysqli_fetch_assoc($result_select))
                                {
                                     echo "<tr>";
                        echo "<td>" . ($row['So_cmnd']) . "</td>";
                        echo "<td>" . ($row['Gioitinh']) . "</td>";
                        echo "<td>" . ($row['Hoten']) . "</td>";
                        echo "<td>" . ($row['Diachi']) . "</td>";
                        echo "<td>" . ($row['Sdt']) . "</td>";
                        echo "</tr>";
                                }
                                 echo "</table>";
                        mysqli_free_result($result_select);
                        }
                    else
                        {
                            echo ("không có dữ liệu");
                        }       

                }   
}
         if(isset($_POST['xoa']))
            {
              
               
                
                    
                       $sql_delete="DELETE FROM `khach_hang` where So_cmnd=$cccd";
                        $result_delete=mysqli_query($conn,$sql_delete);
                        if($result_delete)
                            {
                                echo("xóa thành công");
                            }
                        else
                            {
                                echo("xóa thất bại");
                            }    
                        $result_select=mysqli_query($conn,$sql_select);
                        if(mysqli_num_rows($result_select)>0)
                            {
                               echo "<table border='1'>";
                    echo "<tr><th>Số CMND</th><th>giới tính</th><th>họ tên</th><th>địa chỉ</th><th>số điện thoại</th></tr>";
                               while($row=mysqli_fetch_assoc($result_select))
                                {
                                      echo "<tr>";
                        echo "<td>" . ($row['So_cmnd']) . "</td>";
                        echo "<td>" . ($row['Gioitinh']) . "</td>";
                        echo "<td>" . ($row['Hoten']) . "</td>";
                        echo "<td>" . ($row['Diachi']) . "</td>";
                        echo "<td>" . ($row['Sdt']) . "</td>";
                        echo "</tr>";
                                }
                                 echo "</table>";
                        mysqli_free_result($result_select);
                                }
                                else{
                                    echo("không tồn tại dữ liệu");
                                }
                            }  
                         if(isset($_POST['thoat']))
                            {
                                header("location:cau1.php");
                                exit();
                            }     
                    }

            

               mysqli_close($conn);
?>