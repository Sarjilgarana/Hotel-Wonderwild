<?php
session_start();

$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR:could not connect.".mysqli_connect_error());
}

// Check if form data is submitted
if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['uname']) || !isset($_POST['psw'])){
	echo "<script> alert('Please submit the login form properly'); window.location.href='User_login.php'; </script>";
	exit();
}

// Use prepared statement to prevent SQL injection
$stmt = $link->prepare("SELECT * FROM users WHERE Username = ? AND Password = ?");
if($stmt === false){
	die("ERROR: Prepare failed. ".mysqli_error($link));
}

$stmt->bind_param("ss", $_POST['uname'], $_POST['psw']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_array();

if(empty($row))
{
	//echo "Incorrect credentials";
	echo "<script> alert('Incorrect Credentials'); window.location.href='User_login.php'; </script>";
	exit();
}
else
{
	if($row['status']==1)
	{
		$_SESSION['userid']=$row['UserId'];
		$_SESSION['usrname']=$row['Username'];
		$_SESSION['intime']=date("H:i:s");
		$_SESSION['indate']=date("Y-m-d");
		
		$ent1=$_SESSION['userid'];
		$ent2=$_SESSION['usrname'];
		$ent3=$_SESSION['intime'];
		$ent4=$_SESSION['indate'];
		
		// Use prepared statement for session insert too
		$stmt2 = $link->prepare("INSERT INTO sessions(username,intime,userid,date) VALUES (?,?,?,?)");
		$stmt2->bind_param("ssss", $ent2, $ent3, $ent1, $ent4);
		
		if($stmt2->execute()){
			echo "<script> 
				alert('Login Successfull');
				window.location.href='admin.php';
			</script>";
			exit();
		}
		else
		{
			echo "<script> alert('Error creating session. Please try again.'); window.location.href='User_login.php'; </script>";
			exit();
		}
	}
	else {
		echo "<script> alert('Your User Status is not yet Verified. Please contact administrator.'); window.location.href='User_login.php'; </script>";
		exit();
	}
}

$stmt->close();
mysqli_close($link);
?>
	