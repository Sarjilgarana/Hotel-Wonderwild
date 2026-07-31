<?php
session_start();

$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR: Could not connect. ".mysqli_connect_error());
}

// Validate input
if(!isset($_POST['custid']) || !isset($_POST['method'])){
	echo "<script> alert('Please enter Customer ID and select a payment method'); window.location.href='payments.php'; </script>";
	exit();
}

$custid = $_POST['custid'];
$method = $_POST['method'];

// Get the most recent payment for this customer that is still pending
$sql_check = "SELECT payid, paystat FROM payments WHERE paycustid='$custid' ORDER BY payid DESC LIMIT 1";
$result_check = mysqli_query($link, $sql_check);

if(!$result_check || mysqli_num_rows($result_check) == 0){
	echo "<script> alert('No payment record found for Customer ID $custid'); window.location.href='payments.php'; </script>";
	exit();
}

$payment_row = mysqli_fetch_assoc($result_check);
$payid = $payment_row['payid'];

// Check if already paid
if($payment_row['paystat'] == 'Paid'){
	echo "<script> alert('This payment is already marked as Paid'); window.location.href='payments.php'; </script>";
	exit();
}

// Get current user ID
$userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;

// Update 1: Mark payment as Paid
$sql1 = "UPDATE payments SET paystat='Paid' WHERE payid='$payid'";
if(!mysqli_query($link, $sql1)){
	echo "<script> alert('Error updating payment status: ".mysqli_error($link)."'); window.location.href='payments.php'; </script>";
	exit();
}

// Update 2: Set Payment Method
$sql2 = "UPDATE payments SET Method='$method' WHERE payid='$payid'";
if(!mysqli_query($link, $sql2)){
	echo "<script> alert('Error updating payment method: ".mysqli_error($link)."'); window.location.href='payments.php'; </script>";
	exit();
}

// Update 3: Set Receiver ID (Admin who processed it)
$sql3 = "UPDATE payments SET RecvrId='$userid' WHERE payid='$payid'";
if(!mysqli_query($link, $sql3)){
	echo "<script> alert('Error updating receiver: ".mysqli_error($link)."'); window.location.href='payments.php'; </script>";
	exit();
}

// Success
echo "<script> alert('✓ Payment Settled Successfully!\\n\\nPayment ID: $payid\\nCustomer ID: $custid\\nMethod: $method\\nStatus: PAID'); window.location.href='payments.php'; </script>";

mysqli_close($link);
?>
	