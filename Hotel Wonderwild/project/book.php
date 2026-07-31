<?php
$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR:could not connect.".mysqli_connect_error());
}
$sql0 = "select * from customers";
if(mysqli_query($link,$sql0)){
$result0=mysqli_query($link,$sql0);
$flag = 0;
if($result0)
{
	while($row0=mysqli_fetch_assoc($result0))
	{
		if($row0['custemail']==$_POST['email']){
			$flag=1;
		echo "reched";}
	}
}
if($flag ==0){
	$sql1 = "INSERT INTO customers(Custadd,custemail,cusname,cusmobile,noofguest) values ('".$_POST['Address']."','".$_POST['email']."','".$_POST['Name']."','".$_POST['mobile']."','".$_POST['noofgu']."')";
	if(mysqli_query($link,$sql1)){
		//echo "Record edited sucessfully";
		$sql3="SELECT cusid FROM customers WHERE custemail='".$_POST['email']."'";
		$result=mysqli_query($link,$sql3);
		$row=mysqli_fetch_row($result);
	}else {
		echo "ERROR: could not able to execute $sql1.".mysqli_error($link);
		die();
	}
} else {
	$sql3="SELECT cusid FROM customers WHERE custemail='".$_POST['email']."'";
	$result=mysqli_query($link,$sql3);
	$row=mysqli_fetch_row($result);
}

if(strtotime($_POST['checkin']) < strtotime($_POST['checkout']) && strtotime($_POST['checkin']) > strtotime(date("Y/m/d"))){
	$sql2 = "INSERT INTO bookings(custid,checkin,checkout,roomtype) values ('$row[0]','".$_POST['checkin']."','".$_POST['checkout']."','".$_POST['roomtype']."')";
	if(mysqli_query($link,$sql2)){
		// Display success page with buttons instead of alerting
		?>
		<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
		<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
		<head>
		<title>Hotel Wonderwild | Booking Confirmed</title>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&family=Cormorant+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet" />
		<link href="style.css" rel="stylesheet" type="text/css" />
		<link href="layout.css" rel="stylesheet" type="text/css" />
		<script src="maxheight.js" type="text/javascript"></script>
		<style>
			.success-container {
				text-align: center;
				padding: 50px;
				background: rgba(92,46,0,0.1);
				border-radius: 10px;
				margin: 30px auto;
				max-width: 500px;
				border: 2px solid #5c2e00;
			}
			.success-container h2 {
				color: #4CAF50;
				font-size: 28px;
				margin-bottom: 20px;
			}
			.success-container p {
				color: #333;
				font-size: 16px;
				margin-bottom: 30px;
			}
			.button-group {
				display: flex;
				gap: 15px;
				justify-content: center;
				flex-wrap: wrap;
			}
			.btn {
				padding: 12px 30px;
				border: none;
				border-radius: 5px;
				cursor: pointer;
				font-size: 16px;
				text-decoration: none;
				display: inline-block;
				transition: background 0.3s;
			}
			.btn-check {
				background: rgb(219, 67, 43);
				color: white;
			}
			.btn-check:hover {
				background: rgb(199, 47, 23);
			}
			.btn-home {
				background: #666;
				color: white;
			}
			.btn-home:hover {
				background: #333;
			}
		</style>
		</head>
		<body id="page3" onload="new ElementMaxHeight();">
		<div id="main">
		  <div id="header" class="small">
			<div class="row-1">
			  <div class="wrapper">
				<div class="logo">
				  <h1><a href="#">Wonderwild</a></h1>
				  <em>Hotel</em> <strong>An Escape From Your Lives</strong>
				</div>
			  </div>
			</div>
			<div class="row-2 alt">
			  <div class="indent">
				<div class="header-box-small">
				  <div class="inner">
					<ul class="nav">
					  <li><a href="index.php">Home page</a></li>
					  <li><a href="services.php">Services</a></li>
					  <li><a href="User_login.php">Admin Login</a></li>
					  <li><a href="User_register.php">Register</a></li>
					  <li><a href="status.php">Check Status</a></li>
					  <li><a href="Restaurant.php">Restaurant</a></li>
					</ul>
				  </div>
				</div>
			  </div>
			</div>
		  </div>
		  <br/>
		  <div id="content">
			<div class="wrapper">
			  <div class="content">
				<div class="indent">
				  <div class="success-container">
					<h2>✓ Your Room Has Been Booked!</h2>
					<p>Your booking request has been received successfully. We will inform you about the status soon.</p>
					<div class="button-group">
					  <a href="status.php" class="btn btn-check">Check Status</a>
					  <a href="index.php" class="btn btn-home">Go to Home</a>
					</div>
				  </div>
				</div>
			  </div>
			</div>
		  </div>
		</div>
		</div>
		<?php include 'footer.php'; ?>
		</body>
		</html>
		<?php
	} else {
		echo "ERROR: could not able to execute $sql2.".mysqli_error($link);
	}
} else {
	header('Location:index.php');
}

} else {
	echo "ERROR: could not able to execute $sql0.".mysqli_error($link);
}
mysqli_close($link);
?>
	