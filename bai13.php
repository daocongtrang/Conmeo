<?php
      $kq="";
      function ucln($sothu1,$sothu2)
      {
        while($sothu1!=$sothu2)
            {
                if( $sothu1>$sothu2)
                    {
                       $sothu1-=$sothu2;
                    }
                else
                    {
                        $sothu2-=$sothu1;
                    }        
            }
            return $sothu1;
      }
      function bcnn($sothu1,$sothu2)
       {
         return($sothu1*$sothu2)/ucln($sothu1,$sothu2);
       }
      if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $so1=$_POST["sothu1"];
            $so2=$_POST["sothu2"];
           if(isset($_POST["ucln"]))
            {
                $kq=ucln($so1,$so2);
            }
            elseif(isset($_POST["bcnn"]))
                {
                    $kq=bcnn($so1,$so2);
                }
        }
       
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="bai13.css">
    <title>Document</title>
</head>
<body>
    <section class="box">
    <h1>TÍNH UCLN VÀ BCNN</h1>
    <div class="line"></div>
    <form action="" method="post" autocomplete="off">
        <p>số thứ nhất:<input type="text" name="sothu1" value="<?php echo isset($_POST['sothu1']) ? $_POST['sothu1'] : ''; ?>"></p>
        <p>số thứ hai:<input type="text" name="sothu2" value="<?php echo isset($_POST['sothu2']) ? $_POST['sothu2'] : ''; ?>"></p>
        <p>kết quả:<input type="text" name="ketqua" value="<?php echo $kq;?>"></p>
         <ul class="button">
            <li><input type="submit" name="ucln" value="USCLN"></li>
            <li><input type="submit" name="bcnn" value="BSCNN"></li>
    </form>
    </section>
</body>
</html>
