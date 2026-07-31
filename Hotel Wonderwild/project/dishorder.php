<?php
$link = mysqli_connect("localhost","root","","hotel_management");
if($link===false)
{
	die("ERROR:could not connect.".mysqli_connect_error());
}

// Validate required fields
if(!isset($_POST['email']) || !isset($_POST['name']) || !isset($_POST['cart_items']) || 
   empty($_POST['email']) || empty($_POST['name']) || empty($_POST['cart_items'])){
	echo "<script> alert('Please fill all required fields and add at least one dish'); window.location.href='Restaurant.php'; </script>";
	exit();
}

// Parse cart items from JSON
$cartItems = json_decode($_POST['cart_items'], true);
if(!is_array($cartItems) || count($cartItems) == 0) {
	echo "<script> alert('No items in cart'); window.location.href='Restaurant.php'; </script>";
	exit();
}

// Use prepared statement to find customer
$stmt = $link->prepare("SELECT cusid FROM customers WHERE custemail = ? AND cusname = ?");
if($stmt === false){
	echo "<script> alert('Database error'); window.location.href='Restaurant.php'; </script>";
	exit();
}

$stmt->bind_param("ss", $_POST['email'], $_POST['name']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if($row === null){
	echo "<script> alert('Customer not found. Please register as a customer first.'); window.location.href='Restaurant.php'; </script>";
	exit();
}

$custid = $row['cusid'];
$date = date("Y-m-d");
$ordersPlaced = 0;
$totalAmount = 0;
$orderDetails = array();

// Process each item in the cart
foreach($cartItems as $item) {
	$dishid = intval($item['dishid']);
	$quantity = intval($item['quantity']);
	
	// Get item price
	$stmt2 = $link->prepare("SELECT itemprice, itemname FROM item WHERE itemid = ?");
	if($stmt2 === false){
		continue;
	}
	
	$stmt2->bind_param("i", $dishid);
	$stmt2->execute();
	$result2 = $stmt2->get_result();
	$row2 = $result2->fetch_assoc();
	
	if($row2 === null){
		continue;
	}
	
	$price = $row2['itemprice'];
	$itemname = $row2['itemname'];
	
	// Insert order - one record per item (with quantity embedded in amount calculation or separate orders)
	// For each quantity, create an entry
	for($i = 0; $i < $quantity; $i++) {
		$stmt3 = $link->prepare("INSERT INTO foodorders(itemid, ordcustid, Orderdate, amount) VALUES (?, ?, ?, ?)");
		if($stmt3 === false){
			continue;
		}
		
		$stmt3->bind_param("iisi", $dishid, $custid, $date, $price);
		
		if($stmt3->execute()){
			$ordersPlaced++;
			$totalAmount += $price;
			$orderDetails[] = "$quantity x $itemname (Rs. $price each)";
		}
		$stmt3->close();
	}
	
	$stmt2->close();
}

$stmt->close();
mysqli_close($link);

if($ordersPlaced > 0) {
	$detailsStr = implode("<br/>", $orderDetails);
	echo "<script> 
		alert('Your Order is successfully placed!\\n\\nItems Ordered:\\n$detailsStr\\n\\nTotal: Rs. $totalAmount\\n\\nWe will serve you soon');
		window.location.href='Restaurant.php';
	</script>";
	exit();
}
else{
	echo "<script> 
		alert('Error placing order. Please try again.'); 
		window.location.href='Restaurant.php'; 
	</script>";
	exit();
}
?>
