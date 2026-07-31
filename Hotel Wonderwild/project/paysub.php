<?php
session_start();

$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR: could not connect. ".mysqli_connect_error());
}

// Validate input
if(!isset($_POST['custid']) || !isset($_POST['Rate'])){
	echo "<script> alert('Invalid input. Please provide customer id and discount rate.'); window.location.href='payments.php'; </script>";
	exit();
}

$custid = $_POST['custid'];
$discountRate = $_POST['Rate'];

// Get customer details
$sqlCust = "SELECT cusname FROM customers WHERE cusid='$custid'";
$resultCust = mysqli_query($link, $sqlCust);
$rowCust = mysqli_fetch_assoc($resultCust);

if(!$rowCust){
	echo "<script> alert('Customer not found'); window.location.href='payments.php'; </script>";
	exit();
}

// Get booking details
$sql5 = "SELECT * FROM bookings WHERE custid='$custid' ORDER BY bookid DESC LIMIT 1";
$result5 = mysqli_query($link, $sql5);
$row5 = mysqli_fetch_array($result5);

if(!$row5){
	echo "<script> alert('No booking found for this customer.'); window.location.href='payments.php'; </script>";
	exit();
}

// Get room rent from booking - find the room type and get the rate
$sql1 = "SELECT r.roomrent FROM rooms r INNER JOIN bookings b ON b.roomtype = r.roomtypeid WHERE b.custid='$custid' ORDER BY b.bookid DESC LIMIT 1";
$result1 = mysqli_query($link, $sql1);
$row1 = mysqli_fetch_row($result1);
$roomRent = 0;
if($result1 && mysqli_num_rows($result1) > 0) {
	$roomRent = (int)$row1[0];
}

// Get restaurant amount - SUM all food orders for this customer
$sql2 = "SELECT COALESCE(sum(amount), 0) as totalamt FROM foodorders WHERE ordcustid='$custid'";
$result2 = mysqli_query($link, $sql2);
$row2 = mysqli_fetch_row($result2);
$restAmount = (int)$row2[0];

// Calculate days and total amount
$tym1 = strtotime($row5['checkout']);
$tym2 = strtotime($row5['checkin']);
$days = ($tym1 - $tym2) / (60*60*24);
$days = ceil($days);

$amt = ($roomRent * $days) + $restAmount;
$discountAmount = $amt * ($discountRate / 100);
$amt2 = $amt - $discountAmount;

// Insert payment record
$ent1 = $_SESSION['userid'];
$sql3 = "INSERT INTO payments(Rentamt,Restamt,paycustid,Total,RecvrId) values ('$roomRent','$restAmount','$custid','$amt2','$ent1')";	
if(mysqli_query($link, $sql3)){
	$payid = mysqli_insert_id($link);
	mysqli_close($link);
	?>
	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
	<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
	<head>
	<title>Hotel Wonderwild | Bill Generated</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet" />
	<link href="style.css" rel="stylesheet" type="text/css" />
	<link href="layout.css" rel="stylesheet" type="text/css" />
	<style>
		body {
			background: linear-gradient(to bottom, rgba(153,54,0,1) 0%, rgba(143,40,0,1) 100%);
			font-family: 'Lato', Arial, sans-serif;
		}
		.bill-container {
			max-width: 700px;
			margin: 30px auto;
			padding: 30px;
			background: white;
			border: 3px solid #5c2e00;
			border-radius: 8px;
			box-shadow: 0 4px 12px rgba(0,0,0,0.2);
			color: #333;
		}
		.bill-header {
			text-align: center;
			border-bottom: 3px solid #5c2e00;
			padding-bottom: 15px;
			margin-bottom: 20px;
		}
		.bill-header h1 {
			font-family: 'Playfair Display', Georgia, serif;
			color: #5c2e00;
			margin: 0 0 5px 0;
			font-size: 32px;
			font-weight: 700;
		}
		.bill-header p {
			margin: 5px 0;
			color: #666;
			font-size: 14px;
		}
		.bill-section {
			margin-bottom: 20px;
		}
		.bill-section h3 {
			font-family: 'Playfair Display', Georgia, serif;
			color: #5c2e00;
			border-bottom: 2px solid #ddd;
			padding-bottom: 8px;
			margin: 15px 0 10px 0;
			font-size: 18px;
			font-weight: 700;
		}
		.bill-row {
			display: flex;
			justify-content: space-between;
			padding: 10px 0;
			border-bottom: 1px solid #eee;
			font-size: 15px;
		}
		.bill-row.total {
			font-weight: bold;
			background: #f5f5f5;
			padding: 14px 10px;
			border-top: 2px solid #5c2e00;
			border-bottom: 2px solid #5c2e00;
			font-size: 16px;
		}
		.bill-row.header {
			font-weight: bold;
			color: #5c2e00;
			background: #f9f9f9;
		}
		.bill-label {
			flex: 1;
		}
		.bill-value {
			text-align: right;
			min-width: 100px;
		}
		.bill-actions {
			text-align: center;
			margin-top: 30px;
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
			font-size: 15px;
			text-decoration: none;
			display: inline-block;
			transition: all 0.3s;
			font-weight: 600;
		}
		.btn-primary {
			background: rgb(219, 67, 43);
			color: white;
		}
		.btn-primary:hover {
			background: rgb(199, 47, 23);
			transform: translateY(-2px);
		}
		.btn-secondary {
			background: #666;
			color: white;
		}
		.btn-secondary:hover {
			background: #444;
			transform: translateY(-2px);
		}
		.footer-note {
			font-size: 12px;
			color: #999;
			text-align: center;
			margin-top: 20px;
			padding-top: 15px;
			border-top: 1px solid #ddd;
		}
		@media print {
			.bill-actions { display: none; }
			body { background: white; }
			.bill-container { box-shadow: none; border-color: #999; }
		}
	</style>
	</head>
	<body>
	<div class="bill-container">
		<div class="bill-header">
			<h1>HOTEL WONDERWILD</h1>
			<p>An Escape From Your Lives</p>
			<p style="font-size: 13px; color: #999;">Bill #<?php echo str_pad($payid, 5, '0', STR_PAD_LEFT); ?></p>
		</div>
		
		<div class="bill-section">
			<h3>Guest Information</h3>
			<div class="bill-row">
				<span class="bill-label">Guest ID:</span>
				<span class="bill-value"><?php echo $custid; ?></span>
			</div>
			<div class="bill-row">
				<span class="bill-label">Name:</span>
				<span class="bill-value"><?php echo $rowCust['cusname']; ?></span>
			</div>
			<div class="bill-row">
				<span class="bill-label">Check-in:</span>
				<span class="bill-value"><?php echo date('d-m-Y', strtotime($row5['checkin'])); ?></span>
			</div>
			<div class="bill-row">
				<span class="bill-label">Check-out:</span>
				<span class="bill-value"><?php echo date('d-m-Y', strtotime($row5['checkout'])); ?></span>
			</div>
			<div class="bill-row">
				<span class="bill-label">No. of Nights:</span>
				<span class="bill-value"><?php echo $days; ?></span>
			</div>
		</div>
		
		<div class="bill-section">
			<h3>Billing Details</h3>
			<div class="bill-row header">
				<span class="bill-label">Description</span>
				<span class="bill-value">Amount</span>
			</div>
			<div class="bill-row">
				<span class="bill-label">Room Rent (<?php echo $days; ?> night<?php echo ($days > 1) ? 's' : ''; ?> @ ₹<?php echo number_format($roomRent); ?>)</span>
				<span class="bill-value">₹<?php echo number_format($roomRent * $days, 2); ?></span>
			</div>
			<?php if($restAmount > 0): ?>
				<div class="bill-row">
					<span class="bill-label">Restaurant/Food Charges</span>
					<span class="bill-value">₹<?php echo number_format($restAmount, 2); ?></span>
				</div>
			<?php endif; ?>
			<div class="bill-row">
				<span class="bill-label">Subtotal</span>
				<span class="bill-value">₹<?php echo number_format($amt, 2); ?></span>
			</div>
			<div class="bill-row">
				<span class="bill-label">Discount (<?php echo $discountRate; ?>%)</span>
				<span class="bill-value">-₹<?php echo number_format($discountAmount, 2); ?></span>
			</div>
			<div class="bill-row total">
				<span class="bill-label">TOTAL AMOUNT DUE</span>
				<span class="bill-value">₹<?php echo number_format($amt2, 2); ?></span>
			</div>
		</div>
		
		<div class="footer-note">
			<p>Generated on: <?php echo date('d-m-Y H:i:s'); ?><br/>
			Generated by: <?php echo $_SESSION['usrname']; ?></p>
			<p style="margin-top: 10px;">Thank you for choosing Hotel Wonderwild!</p>
		</div>
		
		<div class="bill-actions">
			<button class="btn btn-primary" onclick="window.print();">Print Bill</button>
			<a href="payments.php" class="btn btn-secondary">Back to Payments</a>
		</div>
	</div>
	</body>
	</html>
	<?php
} else {
	echo "ERROR: Could not generate bill. ".mysqli_error($link);
	mysqli_close($link);
}
?>
