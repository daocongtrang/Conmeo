
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  action="danhsach.php" method="post">
       <input type="submit" name="submit" value="xem du lieu">
       <input type="submit" name="thoat" value=" Thoat">
    </form>
<?php
$servername = "localhost";
$database   = "quanlybanhang";
$username   = "root";
$password   = "";

$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn)
{
    die("Connection failed: " . mysqli_connect_error());
}
if(isset($_POST['submit']))
 {
     $sql = "SELECT * FROM khachhang";
    if($result = mysqli_query($conn, $sql))
    {
        if (mysqli_num_rows($result) > 0) {
    echo "<h3>Danh sách nhân viên :</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Mã nv </th><th>Tên nv</th><th>Năm sinh</th><th>số điện thoại</th><th>Địa chỉ</th></tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . ($row['makh']) . "</td>";
        echo "<td>" . ($row['tenkh']) . "</td>";
        echo "<td>" . ($row['namsinh']) . "</td>";
        echo "<td>" . ($row['dienthoai']) . "</td>";
        echo "<td>" . ($row['diachi']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
     else
        {
            echo "Không có dữ liệu";
        }
    }
    else
    {
        echo "Lỗi truy vấn: " . mysqli_error($conn);
    }
    mysqli_close($conn);
}
if(isset($_POST['thoat']))
        {
             header("Location:baitap2.php");
             exit();
        }
?>
</body>
</html>