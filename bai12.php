<?php
      $kq="";
      if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $so1=$_POST["sothu1"];
            $so2=$_POST["sothu2"];
            if(isset($_POST["cong"]))
                {
                    $kq=$so1+$so2;
                }
            elseif(isset($_POST["tru"]))
                {
                    $kq=$so1-$so2;
                }   
            elseif(isset($_POST["nhan"]))
                {
                    $kq=$so1*$so2;
                }        
            elseif(isset($_POST["chia"]))
                {
                  if($so2!=0)
                    {
                        $kq=$so1/$so2;
                    }
                  else
                    {
                        $kq="lỗi";
                    }  
                } 
            elseif(isset($_POST["mod"]))
                {
                  if($so2!=0)
                    {
                        $kq=$so1%$so2;
                    }
                  else
                    {
                        $kq="lỗi";
                    }  
                } 
        }
       
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="bai12.css">
    <title>Document</title>
</head>
<body>
    <section class="box">
    <h1>Tính toán số học</h1>
    <div class="line"></div>
    <form action="" method="post" autocomplete="off">
        <p>số thứ nhất:<input type="text" name="sothu1" value="<?php echo isset($_POST['sothu1']) ? $_POST['sothu1'] : ''; ?>"></p>
        <p>số thứ hai:<input type="text" name="sothu2" value="<?php echo isset($_POST['sothu2']) ? $_POST['sothu2'] : ''; ?>"></p>
        <p>kết quả:<input type="text" name="ketqua" value="<?php echo $kq;?>"></p>
         <ul class="button">
            <li><input type="submit" name="cong" value="cộng"></li>
            <li><input type="submit" name="tru" value="trừ"></li>
            <li><input type="submit" name="nhan" value="nhân"></li>
            <li><input type="submit" name="chia" value="chia"></li>
            <li><input type="submit" name="mod" value="mod"></li>
        </ul>

    </form>
    </section>
</body>
</html>
