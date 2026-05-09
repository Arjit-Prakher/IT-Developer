<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOKING STATUS</title>
</head>
<body>
<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
    color: #ffffff;
    overflow-x: hidden;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.box{
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    width: 700px;
    height: 250px;
    margin: 20px 0;
    transition: all 0.3s ease;
}

.box:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.7), 0 0 20px #00d4ff;
}

.box .content{
    margin-left: 20px;
    font-size: 18px;
    flex: 1;
}

.box .content h1 {
    color: #00d4ff;
    font-size: 24px;
    margin-bottom: 15px;
    text-shadow: 0 0 10px #00d4ff;
}

.box .content h1:not(:first-child) {
    color: #cccccc;
    font-size: 20px;
    margin-bottom: 10px;
}

.button{
    width: 200px;
    height: 45px;
    background: #00d4ff;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00d4ff;
    margin-top: 20px;
}

.button:hover {
    background: #0099cc;
    box-shadow: 0 0 20px #00d4ff, 0 0 30px #00d4ff;
}

.utton{
    width: 200px;
    height: 45px;
    background: #00d4ff;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00d4ff;
    margin: 20px;
}

.utton:hover {
    background: #0099cc;
    box-shadow: 0 0 20px #00d4ff, 0 0 30px #00d4ff;
}

.utton a{
    text-decoration: none;
    color: #000000;
    font-weight: bold;
}

ul{
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    max-width: 800px;
    margin-bottom: 20px;
    padding: 0;
    list-style: none;
}

ul li{
    font-size: 24px;
    color: #ffffff;
}

.name{
    font-weight: bold;
    color: #00d4ff;
    text-shadow: 0 0 10px #00d4ff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .box {
        flex-direction: column;
        width: 90%;
        height: auto;
        text-align: center;
    }
    .box .content {
        margin-left: 0;
        margin-top: 20px;
    }
    ul {
        flex-direction: column;
        gap: 20px;
    }
    ul li {
        font-size: 20px;
    }
}

</style>



<?php
    require_once('connection.php');
    $email = $_SESSION['email'];

    $sql="select * from booking where EMAIL='$email' order by BOOK_ID DESC LIMIT 1";
    $name = mysqli_query($con,$sql);
    $rows=mysqli_fetch_assoc($name);
    if($rows==null){
        echo '<script>alert("THERE ARE NO BOOKING DETAILS")</script>';
        echo '<script> window.location.href = "cardetails.php";</script>';
    }
    else{
    $sql2="select * from users where EMAIL='$email'";
    $name2 = mysqli_query($con,$sql2);
    $rows2=mysqli_fetch_assoc($name2);
    $car_id=$rows['CAR_ID'];
    $sql3="select * from cars where CAR_ID='$car_id'";
    $name3 = mysqli_query($con,$sql3);
    $rows3=mysqli_fetch_assoc($name3);





?>
   <ul><li> <button  class="utton"><a href="cardetails.php">Go to Home</a></button></li><li class="name">HELLO! <?php echo $rows2['FNAME']." ".$rows2['LNAME']?></li>




</ul>
    <div class="box">
         <div class="content">
             <h1>CAR NAME : <?php echo $rows3['CAR_NAME']?></h1><br>
             <h1>NO OF DAYS : <?php echo $rows['DURATION']?></h1><br>
             <h1>BOOKING STATUS : <?php echo $rows['BOOK_STATUS']?></h1><br>
             
         </div>
     </div>



<?php }
?>
    
</body>
</html>