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
              <li><a href="#" class="current">Waiting Requests</a></li>
              <li><a href="room.php">Hotel Rooms</a></li>
              <li><a href="payments.php">Check Payments</a></li>
			   <li><a href="Allot.php">Allot Rooms</a></li>
			   <li><a href="restadmin.php">Restaurant</a></li>
			   <li><a href="logout.php">Log Out</a></li>
            </ul>
          </div>
        </div>
      </div>
	  <!-- header-box end -->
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
				$sql = "Select * from bookings where bookstatus=0";
				if(mysqli_query($link,$sql)){
				$result=mysqli_query($link,$sql);
				echo "<style>
					table,th,td{
						font-color:#ffffff;
						 border:1px solid #cc9f00;
						 border-collapse:collapse;
					}
				</style>
				<h3>Bookings Pending</h3>
				<br/>
				<table style='width=100%;background-color:white;color:black;'>
				<th style='width=20px;'>
				<tr style='background-color:gold;'>
					<th>Bookid</th>
					<th>Check in</th>
					<th>Check out</th>
					<th>Booking status </th>
					<th>Customer id</th>
					<th>Room type</th>
				</tr>";
				while($row=mysqli_fetch_assoc($result))
				{
				echo "
				<th style='width=20px;'>
				<tr>
					<th>$row[bookid]</th>
					<th>$row[checkin]</th>
					<th>$row[checkout]</th>
					<th>$row[bookstatus]</th>
					<th>$row[custid]</th>
					<th>$row[roomtype]</th>
				</tr>";
				}
				echo"</table>";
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
				
				$sql = "SELECT * FROM users WHERE status=0";
				$result = mysqli_query($link, $sql);
				
				if(!$result){
					echo "ERROR: Query failed - ".mysqli_error($link);
					mysqli_close($link);
					exit();
				}
				
				$num_rows = mysqli_num_rows($result);
				
				echo "<br/>
					<hr/>
					<br/>
				<style>
					.pending-table {
						width: 100%;
						background-color: white;
						color: black;
						border-collapse: collapse;
					border: 2px solid #cc9f00;
					}
					.pending-table th, .pending-table td {
					border: 1px solid #cc9f00;
						padding: 12px;
						text-align: left;
					}
					.pending-table th {
						background-color: gold;
						font-weight: bold;
						color: black;
					}
					.pending-table tr:hover {
						background-color: #f9f9f9;
					}
				</style>
				<br/>
				<h3>🔔 Request Pending (" . $num_rows . " user" . ($num_rows != 1 ? "s" : "") . ")</h3>
				<br/>";
				
				if($num_rows == 0){
					echo "<p style='color:green; font-size:16px; background:#e8f5e9; padding:15px; border-radius:5px;'><strong>✓ No pending requests. All users approved!</strong></p>";
				} else {
					echo "<table class='pending-table'>
						<tr>
							<th>User ID</th>
							<th>Username</th>
							<th>Email</th>
							<th>Mobile</th>
							<th>Role</th>
							<th>Status</th>
						</tr>";
					
					while($row = mysqli_fetch_assoc($result))
					{
						echo "<tr>
							<td>" . $row['userid'] . "</td>
							<td>" . $row['username'] . "</td>
							<td>" . $row['useremail'] . "</td>
							<td>" . $row['usermobile'] . "</td>
							<td>" . $row['role'] . "</td>
							<td style='background-color:#ffebee; color:red; font-weight:bold;'>Pending (0)</td>
						</tr>";
					}
					echo "</table>";
				}
				
				echo '
				<br/>
					<hr/>
					<br/>
				<br/>
				<h3>✅ Approve User Registration</h3>
				<p style="color:#666; margin-bottom:15px;">Enter the User ID from the table above to approve their registration:</p>
            <form action="usersub.php" method="POST" id="reservation-form" style="padding:10px; border:1px solid #cc9f00; background:#f9f9f9; border-radius:5px;">
                <div>
                  <label><strong>User ID to Approve:</strong></label>
					<input type="number" name="userid" size="35" required placeholder="e.g., 1">
                </div>
				<br/>
				<div>
                <div class="button"><button type="submit" style="background: rgb(219, 67, 43); color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;"><span><span>✓ Confirm Registration</span></span></button></div>          
			</form>';
			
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
