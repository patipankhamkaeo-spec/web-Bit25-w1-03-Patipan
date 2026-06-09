<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>while Loop</title>
    <link rel="stylesheet" href="styleforloop.css">
</head>
<body>
    <div class="name">
            <h1>งานที่ 1 ปฏิภาณ คำแก้ว BIT.2/5 เลขที่ 3</h1>
        </div>
    <div class="all">
        <div class="linktap">
            <a href="index.php">For Loop</a>
        </div>
        <div class="box"><form action="">
            <label for="">เลขแม่สูตรคูณ</label> <br>
            <input type="number" name="num" id="">
            <input type="submit" value="คำนวณ">
        </form>
        
    
    <?php
       if(isset($_GET["num"])){
           $num = $_GET["num"];
           echo "สูตรคูณแม่" . $num . "<br>";
           $i = 1;
           while ($i <= 12) {
               echo $num . "X" . $i . "=" . $num * $i . "<br>";
               $i++;
           }
       }
   ?>

    </div>
    </div>
</body>
</html>