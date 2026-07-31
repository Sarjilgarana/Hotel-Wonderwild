<?php
$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR:could not connect.".mysqli_connect_error());
}

// Check if this is a POST request from the registration form
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
	header('Location:User_login.php');
	exit();
}

// Check if all required POST variables are set
$required_fields = ['role', 'Username', 'Address', 'Email', 'Mobile', 'Password'];
$missing_fields = [];

foreach($required_fields as $field){
	if(!isset($_POST[$field]) || empty($_POST[$field])){
		$missing_fields[] = $field;
	}
}

if(!empty($missing_fields)){
	die("ERROR: Missing required fields: " . implode(", ", $missing_fields) . ". Please go back and fill all fields.");
}

// Use prepared statement to prevent SQL injection
$stmt = $link->prepare("INSERT INTO users(Role,Username,UserAddress,UserEmail,UserMobile,Password,status) VALUES (?,?,?,?,?,?,1)");

if($stmt === false){
	die("ERROR: Prepare failed. ".mysqli_error($link));
}

// Bind parameters
$stmt->bind_param(
	"ssssss",
	$_POST['role'],
	$_POST['Username'],
	$_POST['Address'],
	$_POST['Email'],
	$_POST['Mobile'],
	$_POST['Password']
);

// Execute the statement
if($stmt->execute()){
	echo "<script> 
		alert('Registration Complete. Login Now');
		window.location.href='User_login.php';
	</script>";
	exit();
}
else{
	$error_msg = $stmt->error;
	
	// Check for duplicate email error
	if(strpos($error_msg, 'UserEmail') !== false || strpos($error_msg, 'Duplicate entry') !== false){
		echo "<script> alert('This email address is already registered. Please use a different email.'); window.location.href='user_register.php'; </script>";
	}
	// Check for duplicate username error
	else if(strpos($error_msg, 'Username') !== false){
		echo "<script> alert('This username already exists. Please choose a different username.'); window.location.href='user_register.php'; </script>";
	}
	else{
		echo "<script> alert('Registration Error: ".$error_msg."'); window.location.href='user_register.php'; </script>";
	}
	exit();
}

$stmt->close();
mysqli_close($link);
?>
	
	
