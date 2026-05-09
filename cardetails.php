<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details</title>
    
</head>

<body class="body">

<style>
*{
    margin: 0;
    padding: 0;

}

body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
    color: #ffffff;
    overflow-x: hidden;
}
.navbar {
    width: 90%;
    max-width: 1200px;
    height: 70px;
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
    position: absolute;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    z-index: 10;
}

.icon {
    display: flex;
    align-items: center;
}

.logo {
    color: #00d4ff;
    font-size: 28px;
    font-weight: bold;
    text-shadow: 0 0 10px #00d4ff, 0 0 20px #00d4ff;
    margin: 0;
}

.menu ul {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    align-items: center;
}

.menu ul li {
    margin: 0 10px;
}

.menu ul li a {
    text-decoration: none;
    color: #ffffff;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.3s ease;
    padding: 10px 15px;
    border-radius: 15px;
}

.menu ul li a:hover {
    color: #00d4ff;
    background: rgba(0, 212, 255, 0.1);
    box-shadow: 0 0 10px #00d4ff;
}
.box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    width: 600px;
    height: 200px;
    transition: all 0.3s ease;
}

.box:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.7), 0 0 20px #00d4ff;
}

.box .imgBx {
    width: 150px;
    flex: 0 0 150px;
    margin-right: 20px;
}

.box .imgBx img {
    max-width: 100%;
    border-radius: 10px;
}

.box .content {
    flex: 1;
}

.box .content h1 {
    color: #00d4ff;
    font-size: 24px;
    margin-bottom: 10px;
    text-shadow: 0 0 10px #00d4ff;
}

.box .content h2 {
    color: #cccccc;
    font-size: 16px;
    margin-bottom: 5px;
}

.box .content h2 a {
    color: #ffffff;
    font-weight: bold;
}

.utton {
    width: 120px;
    height: 40px;
    background: #00d4ff;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00d4ff;
    margin-top: 10px;
}

.utton:hover {
    background: #0099cc;
    box-shadow: 0 0 20px #00d4ff, 0 0 30px #00d4ff;
}

.utton a {
    text-decoration: none;
    color: #000000;
    font-weight: bold;
}




.de {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    list-style: none;
    padding: 0;
    margin-top: 40px;
}





.nn {
    background: #00d4ff;
    border: none;
    border-radius: 20px;
    padding: 10px 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00d4ff;
}

.nn:hover {
    background: #0099cc;
    box-shadow: 0 0 20px #00d4ff, 0 0 30px #00d4ff;
}

.nn a {
    text-decoration: none;
    color: #000000;
    font-weight: bold;
}

.overview {
    text-align: center;
    margin-top: 120px;
    font-size: 36px;
    color: #00d4ff;
    text-shadow: 0 0 10px #00d4ff;
    margin-bottom: 40px;
}

.circle {
    border-radius: 50%;
    width: 40px;
    height: 40px;
    object-fit: cover;
}

.phello {
    color: #cccccc;
    font-size: 14px;
    margin-left: 10px;
}

#pname {
    color: #00d4ff;
    font-weight: bold;
}

#stat:hover {
    color: #00d4ff;
    text-shadow: 0 0 10px #00d4ff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        height: auto;
        padding: 20px;
    }
    .menu ul {
        flex-direction: column;
        margin-top: 20px;
    }
    .menu ul li {
        margin: 5px 0;
    }
    .box {
        flex-direction: column;
        width: 90%;
        height: auto;
        text-align: center;
    }
    .box .imgBx {
        margin-right: 0;
        margin-bottom: 20px;
    }
    .overview {
        margin-top: 150px;
        font-size: 28px;
    }
}




</style>


<?php 
    require_once('connection.php');

    $value = $_SESSION['email'];
    $_SESSION['email'] = $value;
    
    $sql="select * from users where EMAIL='$value'";
    $name = mysqli_query($con,$sql);
    $rows=mysqli_fetch_assoc($name);
    $sql2="select *from cars where AVAILABLE='Y'";
    $cars= mysqli_query($con,$sql2);
    
    // $row=mysqli_fetch_assoc($cars);
    
    
    ?>






</script>
  <div class="cd">
    <div class="main">
        <div class="navbar">
            <div class="icon">
                <h2 class="logo">Cars Today</h2>
            </div>
            <div class="menu">
               
                <ul>
                    <li><a href="#">HOME</a></li>
                    <li><a href="aboutus2.html">ABOUT</a></li>
                    
                    <li><a href="contactus2.html">CONTACT</a></li>
                    <li><a href="feedback/Feedbacks.php">FEEDBACK</a></li>
                    <li><button class="nn"><a href="index.php">LOGOUT</a></button></li>
                    <li><p class="phello">Greetings!<a id="pname"><?php echo $rows['FNAME']." ".$rows['LNAME']?></a></p></li>
                    <li><a id="stat" href="bookinstatus.php">BOOKING STATUS</a></li>
                </ul>
            </div>
            
            
        </div>
      <div><h1 class="overview">OUR CARS OVERVIEW</h1>

    <ul class="de">
    <?php
        while($result= mysqli_fetch_array($cars))
        {
            // echo $result['CAR_ID'];
            // echo $result['AVAILABLE'];
            
    ?>    
    
    <li>
    <form method="POST">
    <div class="box">
       <div class="imgBx">
            <img src="images/<?php echo $result['CAR_IMG']?>">
        </div>
        <div class="content">
            <?php $res=$result['CAR_ID'];?>
            <h1><?php echo $result['CAR_NAME']?></h1>
            <h2>Fuel Type : <a><?php echo $result['FUEL_TYPE']?></a> </h2>
            <h2>CAPACITY : <a><?php echo $result['CAPACITY']?></a> </h2>
            <h2>Rent Per Day : <a>₹<?php echo $result['PRICE']?>/-</a></h2>
            <button type="submit"  name="booknow" class="utton" style="margin-top: 5px;"><a href="booking.php?id=<?php echo $res;?>">book</a></button>
        </div>
    </div></form></li>
    <?php
        }
    
    ?>
    <?php 
    require_once('connection.php');
        

    $value = $_SESSION['email'];
    
    $sql="select * from users where EMAIL='$value'";
    $name = mysqli_query($con,$sql);
    $rows=mysqli_fetch_assoc($name);
    // // $sql2="select *from cars where CAR_ID=1";
    // $cars= mysqli_query($con,"select *from cars where CAR_ID=1");
    
    // $row=mysqli_fetch_assoc($cars);
    
        
        
    
    
    ?>


    


    <!-- <li>
        <div class="box">
           <div class="imgBx">
                <img src="images/lamborghini.webp">
            </div>
            <div class="content">
                <h2>LAMBORGHINI</h2>
                <p>It has a stuning look and its in good condition.</p>
                <h1><a>₹15,000/-</a></h1>
                <button class="button" ><a href="booking.html">BOOK NOW</a></button>
            </div>
        </div></li>
        <li>
            <div class="box">
               <div class="imgBx">
                    <img src="images/porsche.jpg ">
                </div>
                <div class="content">
                    <h2>PORSCHE</h2>
                    <p>It is a cheap and best car for the family trips. <br>
                    </p>
                    <h1><a>₹10,000/-</a></h1>
                    <button class="button" ><a href="booking.html">BOOK NOW</a></button>
                </div>
            </div></li> -->
            
                
           
    </ul>
    </div>
  </div>
  </div>
    
    

 
    
     
</body>
</html>