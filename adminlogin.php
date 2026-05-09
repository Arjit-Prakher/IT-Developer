<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN LOGIN</title>
    <!-- <link rel="stylesheet" href="css/adlog.css">     -->
    <script type="text/javascript">
        function preventBack() {
            window.history.forward(); 
        }
          
        setTimeout("preventBack()", 0);
          
        window.onunload = function () { null };
    </script>
</head>
<body>
<style>
body {
    width: 90%;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
    height: 95vh;
    font-family: 'Arial', sans-serif;
    color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
}

.form {
    width: 300px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
}

.form h2 {
    width: 90%;
    font-family: sans-serif;
    text-align: center;
    color: #00d4ff;
    font-size: 24px;
    text-shadow: 0 0 10px #00d4ff;
    margin-bottom: 20px;
}

.h {
    width: 100%;
    height: 40px;
    background: transparent;
    border: none;
    border-bottom: 1px solid #00d4ff;
    color: #ffffff;
    font-size: 16px;
    margin-bottom: 20px;
    outline: none;
    padding: 10px 0;
}

.h:focus {
    border-bottom-color: #00d4ff;
    box-shadow: 0 0 10px #00d4ff;
}

::placeholder {
    color: #cccccc;
    font-family: Arial;
}

.btnn {
    width: 100%;
    height: 45px;
    background: #00d4ff;
    border: none;
    border-radius: 25px;
    margin-top: 30px;
    font-size: 18px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00d4ff;
}

.btnn:hover {
    background: #0099cc;
    box-shadow: 0 0 20px #00d4ff, 0 0 30px #00d4ff;
}

.btnn a {
    text-decoration: none;
    color: #000000;
    font-weight: bold;
}

.form .link {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    padding-top: 20px;
    text-align: center;
    color: #cccccc;
}

.form .link a {
    text-decoration: none;
    color: #00d4ff;
    font-weight: bold;
}

.form .link a:hover {
    text-shadow: 0 0 10px #00d4ff;
}

.helloadmin {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

.helloadmin h1 {
    font-family: 'Times New Roman';
    font-size: 50px;
    color: #00d4ff;
    text-shadow: 0 0 10px #00d4ff;
    margin: 0;
}

.back {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 150px;
    height: 40px;
    background: #00d4ff;
    border: none;
    border-radius: 20px;
    font-size: 18px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00d4ff;
}

.back:hover {
    background: #0099cc;
    box-shadow: 0 0 20px #00d4ff, 0 0 30px #00d4ff;
}

.back a {
    text-decoration: none;
    color: #000000;
    font-weight: bold;
}
</style>

<?php
    require_once('connection.php');
    if(isset($_POST['adlog'])){
        $id=$_POST['adid'];
        $pass=$_POST['adpass'];
        
        
        if(empty($id)|| empty($pass))
        {
            echo '<script>alert("please fill the blanks")</script>';
        }

        else{
            $query="select *from admin where ADMIN_ID='$id'";
            $res=mysqli_query($con,$query);
            if($row=mysqli_fetch_assoc($res)){
                $db_password = $row['ADMIN_PASSWORD'];
                if($pass  == $db_password)
                {
                    
                    // session_start();
                    // $_SESSION['email'] = $email;
                    echo '<script>alert("Welcome ADMINISTRATOR!");</script>';
                    header("location: admindash.php");
                    
                }
                else{
                    echo '<script>alert("Enter a proper password")</script>';
                }



                



            }
            else{
                echo '<script>alert("enter a proper email")</script>';
            }
        }
    }




    







?>




<button class="back"><a href="index.php">Go To Home</a></button>
    <div class="helloadmin">
    <h1>HELLO ADMIN!</h1></div>

    
    <form class="form" method="POST">
        <h2>Admin Login</h2>
        <input class="h" type="text" name="adid" placeholder="Enter admin user id">
        <input class="h" type="password" name="adpass" placeholder="Enter admin password">
        <input type="submit" class="btnn" value="LOGIN" name="adlog" >
    </form>
    
    

</body>
</html>