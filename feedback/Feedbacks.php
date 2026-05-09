<?php
session_start();
require_once('../connection.php');
?>
<!doctype html>
	<html>
		<head>
  		  <title>
		    Feedback</title>
		  <link rel="stylesheet" href="css/bootstrap.min.css">
		  <script src="js/bootstrap.min.js"></script>
		  <script src="js/jquery-3.3.1.min.js"></script>
		  <link rel="stylesheet" href="Stylesheet.css">
		  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
		  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		</head>
	<style>
	body{
		background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
		background-attachment:fixed;
		min-height: 100vh;
	}

</style>	
<body>
<?php
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

if(isset($_POST['submit'])){
	if(empty($email)){
		echo '<script>alert("Please login first to submit feedback"); window.location.href="../index.php";</script>';
		exit();
	}
	$comment=mysqli_real_escape_string($con,$_POST['comment']);
	$sql="insert into  feedback (EMAIL,COMMENT) values('$email','$comment')";
	$result = mysqli_query($con,$sql);
	echo '<script>alert("Feedback Sent Successfully!!THANK YOU!!")</script>';
	header("Location: ../cardetails.php");
	
}





?>

<button class="btn" style="
                        width: 150px;
                        background: #00d4ff;
                        color: #000000;
                        border: none;
                        cursor: pointer;
                        padding: 10px;
                        font-size: 18px;
                        margin-left:100px;
						margin-top:25px;
						border-radius: 5px;
						transition: all 0.3s ease;
						box-shadow: 0 0 10px #00d4ff;
                    "><a href="../cardetails.php" style="
                    text-decoration: none;
                    color: #000000;">Go To Home</a></button>	

<br><br><br>
	<div id="form">	
		
		<div class="col-md-12" id ="mainform">
			<div class="col-sm-6">
			   <h2  class="contact-us" style="font-size:72px; color:#00d4ff; text-shadow: 0 0 10px #00d4ff;"><strong style="font-size:5cm; color:#00d4ff; text-shadow: 0 0 10px #00d4ff;">F</strong>eedback.</h2>
			</div>
			<div class="col-sm-6" >
				<form method="POST">
				<label style="color: #00d4ff; text-shadow: 0 0 5px #00d4ff;"><h4>Name:</h4> </label><input type="text" name="name" size="20"  class=" form-control" placeholder="User name" style="background: rgba(255,255,255,0.1); color: #ffffff; border: 1px solid #00d4ff; border-radius: 5px;" required />
				<label style="color: #00d4ff; text-shadow: 0 0 5px #00d4ff;"><h4>Email:</h4></label> <input type="email" name="email" size="20"  class=" form-control" placeholder="User Email" value="<?php echo htmlspecialchars($email); ?>" style="background: rgba(255,255,255,0.1); color: #ffffff; border: 1px solid #00d4ff; border-radius: 5px;" required/>
				<h4 style="color: #00d4ff; text-shadow: 0 0 5px #00d4ff;">Comments:</h4><textarea class="form-control"   name="comment" rows="6"  placeholder="Message" style="background: rgba(255,255,255,0.1); color: #ffffff; border: 1px solid #00d4ff; border-radius: 5px;" required></textarea>
				<br>
				<input type="submit" class="btn btn-info" id="btn" style="background: #00d4ff; color: #000000; text-shadow:0 0 3px #00d4ff; font-size:24px; border: none; border-radius: 5px; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 0 10px #00d4ff;" value="SUBMIT" name="submit">
				</form>
			</div>
		</div>
	</div>


</div>
	</body>
</html>
