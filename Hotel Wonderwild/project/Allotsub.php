<?php
$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR: Could not connect. ".mysqli_connect_error());
}

// Validate input
if(!isset($_POST['bookid']) || !isset($_POST['roomid'])){
	echo "<script> alert('Please enter both Booking ID and Room ID'); window.location.href='Allot.php'; </script>";
	exit();
}

$bookid = $_POST['bookid'];
$roomid = $_POST['roomid'];

// Step 1: Verify booking exists and get customer ID
$sql_check_booking = "SELECT custid FROM bookings WHERE bookid='$bookid'";
$result_check = mysqli_query($link, $sql_check_booking);

if(!$result_check){
	echo "<script> alert('Database error: ".mysqli_error($link)."'); window.location.href='Allot.php'; </script>";
	exit();
}

$booking_row = mysqli_fetch_row($result_check);

if(!$booking_row || !$booking_row[0]){
	echo "<script> alert('Error: Booking ID $bookid not found or has no customer assigned'); window.location.href='Allot.php'; </script>";
	exit();
}

$custid = $booking_row[0];

// Step 2: Verify room exists
$sql_check_room = "SELECT room_id FROM rooms WHERE room_id='$roomid'";
$result_room = mysqli_query($link, $sql_check_room);

if(!$result_room || mysqli_num_rows($result_room) == 0){
	echo "<script> alert('Error: Room ID $roomid not found'); window.location.href='Allot.php'; </script>";
	exit();
}

// Step 3: Update booking status to confirmed
$sql1 = "UPDATE bookings SET bookstatus='1' WHERE bookid='$bookid'";
if(!mysqli_query($link, $sql1)){
	echo "<script> alert('Error updating booking: ".mysqli_error($link)."'); window.location.href='Allot.php'; </script>";
	exit();
}

// Step 4: Mark room as unavailable
$sql2 = "UPDATE rooms SET availstatus='0' WHERE room_id='$roomid'";
if(!mysqli_query($link, $sql2)){
	echo "<script> alert('Error updating room availability: ".mysqli_error($link)."'); window.location.href='Allot.php'; </script>";
	exit();
}

// Step 5: Link customer to room
$sql4 = "UPDATE rooms SET occcustid='$custid' WHERE room_id='$roomid'";
if(!mysqli_query($link, $sql4)){
	echo "<script> alert('Error assigning customer to room: ".mysqli_error($link)."'); window.location.href='Allot.php'; </script>";
	exit();
}

// Success!
echo "<script> alert('Room successfully allotted!\\n\\nBooking ID: $bookid\\nRoom ID: $roomid\\nCustomer ID: $custid'); window.location.href='Allot.php'; </script>";

mysqli_close($link);
?>
	