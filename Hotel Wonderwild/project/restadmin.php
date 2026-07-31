<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title> Hotel Wonderwild</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&family=Cormorant+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet" />
<link href="style.css" rel="stylesheet" type="text/css" />
<link href="layout.css" rel="stylesheet" type="text/css" />
<script src="maxheight.js" type="text/javascript"></script>
<!--[if lt IE 7]>
<link href="ie_style.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="ie_png.js"></script>
<script type="text/javascript">ie_png.fix('.png, #header .row-2, #header .nav li a, #content, .gallery li');</script>
<![endif]-->
</head>
<body id="page1" onload="new ElementMaxHeight();">
<div id="main">
  <!-- header -->
  <div id="header">
    <div class="row-1">
      <div class="wrapper">
        <div class="logo">
          <h1><a href="#">Wonderwild</a></h1>
          <em>Hotel</em> <strong>An Escape From Your Lives</strong> </div>
      </div>
    </div>
    <div class="row-2">
      <div class="indent">
        <!-- header-box begin -->
        <div class="header-box">
          <div class="inner">
            <ul class="nav">
              <li><a href="admin.php" >Waiting Requests</a></li>
              <li><a href="room.php">Hotel Rooms</a></li>
              <li><a href="payments.php">Check Payments</a></li>
			   <li><a href="Allot.php">Allot Rooms</a></li>
			   <li><a href="Restaurant.php" class="current">Restaurant</a></li>
			   <li><a href="logout.php">Log Out</a></li>
            </ul>
          </div>
        </div>
        <!-- header-box end -->
      </div>
    </div>
  </div>
  <!-- content -->
<br/> 
 <div id="content">
    <!--<div class="wrapper">
      <div class="form">
        <!-- box begin -->
        <div class="box maxheight">
          <div class="inner">
		   <div>
		<?php
			$link = mysqli_connect("localhost","root","","hotel_management");
			if($link===false)
			{
				die("ERROR:could not connect.".mysqli_connect_error());
			}
				echo "<h3>You are logged in as ";
				session_start();
				$ent=$_SESSION['usrname'];
				echo "$ent</h3>";
			mysqli_close($link);
		?>
		</div>
			<hr/>
			<br/>
			<?php
				$link = mysqli_connect("localhost","root","","hotel_management");
				if($link===false)
				{
					die("ERROR:could not connect.".mysqli_connect_error());
				}
				$sql = "Select itemname,itemid,itemprice from item";
				if(mysqli_query($link,$sql)){
				$result=mysqli_query($link,$sql);
				//$row=mysqli_fetch_row($result);
				echo "
			<br/><style>
					table,th,td{
						font-color:#ffffff;
						 border:1px solid #cc9f00;
						 border-collapse:collapse;
					}
				</style>
				<h3>Menu</h3>
				<table style='width=100%;background-color:white;color:black;'>
				<th style='width=30px;'>
				<tr  style='background-color:gold;'>
					<th> Item id</th>
					<th> Item name</th>
					<th> Item price</th>
				</tr>";
				while($row=mysqli_fetch_assoc($result))
				{
				echo "
				<th style='width=30px;'>
				<tr>
					<th>$row[itemid]</th>
					<th>$row[itemname]</th>
					<th>$row[itemprice]</th>
				</tr>";
				}
				echo"</table>";
				echo '<br/>
				<hr/>
			<br/>
				<br/>
				<br/>
				<h3>Add Dishes:</h3>
            <form action="dishsub.php" method="POST" id="reservation-form" style="border:1px solid #cc9f00; padding:10px;">
			<fieldset>
                <div>
                  <label>Item name:</label>
                  <input type="text" name="name" size="35">
                </div>
				<br/>
                <div>
                  <label>Item Price(per serving):</label>
                  <input type="int" name="price" size="35">
                </div>
				<br/>
				<div>
				<br/>
                <div class="button"><button type="submit" style="background: rgb(219, 67, 43)"><span><span>Add Dish</span></span></button></div>          
			</fieldset>
			</form>
			<br/>';
				}
				else{
					echo "ERROR: could not able to execute $sql.".mysqli_error($link);
				}
				mysqli_close($link);
				?>
		  	<?php
				$link = mysqli_connect("localhost","root","","hotel_management");
				if($link===false)
				{
					die("ERROR:could not connect.".mysqli_connect_error());
				}
				$sql = "Select * from foodorders";
				if(mysqli_query($link,$sql)){
				$result=mysqli_query($link,$sql);
				//$row=mysqli_fetch_row($result);
				echo "<br/>
				<hr/>
			<br/>
				<style>
					table,th,td{
						font-color:#ffffff;
						 border:1px solid #cc9f00;
						 border-collapse:collapse;
					}
				</style>
				<h3>Orders</h3>
				<table style='width=100%;background-color:white;color:black;'>
				<th style='width=30px;'>
				<tr  style='background-color:gold;'>
					<th> Order id</th>
					<th> Item id</th>
					<th> Customer id</th>
					<th> Order date</th>
					<th> Bill amount</th>
				</tr>";
				while($row=mysqli_fetch_assoc($result))
				{
				echo "
				<th style='width=30px;'>
				<tr>
					<th>$row[Orderid]</th>
					<th>$row[Itemid]</th>
					<th>$row[ordcustid]</th>
					<th>$row[Orderdate]</th>
					<th>$row[amount]</th>
				</tr>";
				}
				echo"</table>";
				}
				else{
					echo "ERROR: could not able to execute $sql.".mysqli_error($link);
				}
				mysqli_close($link);
				?>
			<br/>
			<hr/>
			<br/>
			<?php
				$link = mysqli_connect("localhost","root","","hotel_management");
				if($link===false)
				{
					die("ERROR:could not connect.".mysqli_connect_error());
				}
				
				// Handle order approval
				if(isset($_POST['approve_order']))
				{
					$order_id = $_POST['order_id'];
					$sql_update = "UPDATE foodorders SET status='Accepted' WHERE Orderid='$order_id'";
					if(mysqli_query($link, $sql_update))
					{
						echo "<p style='color: #4CAF50; font-weight: bold;'>✓ Order #$order_id has been accepted!</p>";
					}
					else
					{
						echo "<p style='color: #f44336; font-weight: bold;'>✗ Error accepting order</p>";
					}
				}
				
				// Handle order cancellation
				if(isset($_POST['cancel_order']))
				{
					$order_id = $_POST['order_id'];
					$sql_update = "UPDATE foodorders SET status='Cancelled' WHERE Orderid='$order_id'";
					if(mysqli_query($link, $sql_update))
					{
						echo "<p style='color: #f44336; font-weight: bold;'>✗ Order #$order_id has been Cancelled!</p>";
					}
					else
					{
						echo "<p style='color: #f44336; font-weight: bold;'>✗ Error cancelling order</p>";
					}
				}
				
				// Display pending orders for approval
				$sql = "Select fo.Orderid, fo.Itemid, i.itemname, fo.ordcustid, c.cusname, fo.Orderdate, fo.amount, fo.status 
				        from foodorders fo 
				        join item i on fo.Itemid = i.itemid 
				        join customers c on fo.ordcustid = c.cusid
				        where fo.status = 'Pending'
				        order by fo.Orderid DESC";
				        
				if(mysqli_query($link,$sql)){
					$result=mysqli_query($link,$sql);
					echo "
					<style>
						.order-table, .order-table th, .order-table td {
							border: 1px solid #cc9f00;
							border-collapse: collapse;
						}
						.approve-btn {
							background: #4CAF50;
							color: white;
							padding: 8px 15px;
							border: none;
							border-radius: 4px;
							cursor: pointer;
							font-weight: bold;
							transition: background 0.3s;
							margin-right: 5px;
						}
						.approve-btn:hover {
							background: #45a049;
						}
						.cancel-btn {
							background: #f44336;
							color: white;
							padding: 8px 15px;
							border: none;
							border-radius: 4px;
							cursor: pointer;
							font-weight: bold;
							transition: background 0.3s;
						}
						.cancel-btn:hover {
							background: #da190b;
						}
						.approve-btn:disabled, .cancel-btn:disabled {
							opacity: 0.6;
							cursor: not-allowed;
						}
						.approved-status {
							background-color: #4CAF50;
							color: white;
							padding: 5px 10px;
							border-radius: 3px;
							font-weight: bold;
						}
						.pending-status {
							background-color: #ff9800;
							color: white;
							padding: 5px 10px;
							border-radius: 3px;
							font-weight: bold;
						}
						.cancelled-status {
							background-color: #9e9e9e;
							color: white;
							padding: 5px 10px;
							border-radius: 3px;
							font-weight: bold;
						}
					</style>
					<h3>Order Approval Management</h3>
					<table style='width:100%;background-color:white;color:black;' class='order-table'>
					<tr style='background-color:gold;'>
						<th>Order ID</th>
						<th>Dish Name</th>
						<th>Customer Name</th>
						<th>Price</th>
						<th>Order Date</th>
						<th>Status</th>
						<th>Action</th>
					</tr>";
					
					while($row=mysqli_fetch_assoc($result))
					{
						$status = isset($row['status']) ? $row['status'] : 'Pending';
						
						// Determine status class
						if($status == 'Accepted') {
							$status_class = 'approved-status';
						} elseif($status == 'Cancelled') {
							$status_class = 'cancelled-status';
						} else {
							$status_class = 'pending-status';
						}
						
						// Determine button states
						$is_processed = ($status == 'Accepted' || $status == 'Cancelled');
						$button_display = $is_processed ? 'disabled' : '';
						
						echo "
						<tr>
							<td>".$row['Orderid']."</td>
							<td>".$row['itemname']."</td>
							<td>".$row['cusname']."</td>
							<td>₹".$row['amount']."</td>
							<td>".$row['Orderdate']."</td>
							<td><span class='$status_class'>$status</span></td>
							<td>
								<form method='POST' style='display: inline;'>
									<input type='hidden' name='order_id' value='".$row['Orderid']."'>
									<button type='submit' name='approve_order' class='approve-btn' $button_display>Accept</button>
									<button type='submit' name='cancel_order' class='cancel-btn' $button_display>Cancel</button>
								</form>
							</td>
						</tr>";
					}
					echo "</table>";
				}
				else{
					echo "ERROR: could not able to execute $sql.".mysqli_error($link);
				}
				mysqli_close($link);
				?>
			</div>
        <!--</div>
        <!-- box end -->
      </div>
    </div>
  </div>
</div>
</body>
</html>
