<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>Hotel Wonderwild| Services</title>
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
<body id="page2" onload="new ElementMaxHeight();">
<div id="main">
  <!-- header -->
  <div id="header" class="small">
    <div class="row-1">
      <div class="wrapper">
        <div class="logo">
          <h1><a href="#">Wonderwild</a></h1>
          <em>Hotel</em> <strong>An Escape From Your Lives</strong> </div>
      </div>
    </div>
    <div class="row-2 alt">
      <div class="indent">
        <!-- header-box-small begin -->
        <div class="header-box-small">
          <div class="inner">
            <ul class="nav">
              <li><a href="index.php">Home page</a></li>
              <li><a href="services.php">Services</a></li>
              <li><a href="User_login.php">Admin Login</a></li>
			   <li><a href="User_register.php">Register</a></li>
			   <li><a href="status.php">Check Status</a></li>
			   <li><a href="Restaurant.php"   class="current">Restaurant</a></li>
            </ul>
          </div>
        </div>
        <!-- header-box-small end -->
      </div>
    </div>
  </div>
  <!-- content -->
  <br/>
  <div id="content">
    <div class="wrapper">
      <div class="content">
        <div class="indent">
		<div><!-- style="background: rgba(92,46,0,1);
background: -moz-linear-gradient(top, rgba(92,46,0,1) 0%, rgba(82,38,0,1) 0%, rgba(107,52,0,1) 38%, rgba(82,38,0,1) 70%, rgba(82,38,0,1) 83%, rgba(87,38,0,1) 100%);
background: -webkit-gradient(left top, left bottom, color-stop(0%, rgba(92,46,0,1)), color-stop(0%, rgba(82,38,0,1)), color-stop(38%, rgba(107,52,0,1)), color-stop(70%, rgba(82,38,0,1)), color-stop(83%, rgba(82,38,0,1)), color-stop(100%, rgba(87,38,0,1)));
background: -webkit-linear-gradient(top, rgba(92,46,0,1) 0%, rgba(82,38,0,1) 0%, rgba(107,52,0,1) 38%, rgba(82,38,0,1) 70%, rgba(82,38,0,1) 83%, rgba(87,38,0,1) 100%);
background: -o-linear-gradient(top, rgba(92,46,0,1) 0%, rgba(82,38,0,1) 0%, rgba(107,52,0,1) 38%, rgba(82,38,0,1) 70%, rgba(82,38,0,1) 83%, rgba(87,38,0,1) 100%);
background: -ms-linear-gradient(top, rgba(92,46,0,1) 0%, rgba(82,38,0,1) 0%, rgba(107,52,0,1) 38%, rgba(82,38,0,1) 70%, rgba(82,38,0,1) 83%, rgba(87,38,0,1) 100%);
background: linear-gradient(to bottom, rgba(92,46,0,1) 0%, rgba(82,38,0,1) 0%, rgba(107,52,0,1) 38%, rgba(82,38,0,1) 70%, rgba(82,38,0,1) 83%, rgba(87,38,0,1) 100%);
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#5c2e00', endColorstr='#572600', GradientType=0 );"-->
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
				echo "<style>
					table,th,td{
						font-color:#ffffff;
						 border:1px solid #cc9f00;
						 border-collapse:collapse;
					}
				</style>
				<h3>Menu</h3>
				<table style='width=100%;background-color:white;color:black;'>
				<th style='width=30px;'>
				<tr style='background-color:gold;'>
					<th>dish id</th>
					<th>dish name</th>
					<th>dish price (per serve)</th>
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
				echo '
				<br/>
				<br/>
				 <h3>Order Multiple Dishes:</h3>
            <form action="dishorder.php" method="POST" id="foodorder-form" style="padding:10px; border:1px solid #cc9f00">
                <div>
                  <label>Enter email</label>
                  <input type="email" name="email" size="35" id="email" required>
                </div>
				<br/>
                <div>
                  <label>Enter name</label>
                  <input type="text" name="name" size="35" id="name" required>
                </div>
				<br/>
				<div>
				 <label>Select dish id</label>
                  <input type="number" id="dishid" min="1" size="10" placeholder="Enter dish ID">
                </div>
				<br/>
				<div>
				 <label>Quantity</label>
                  <input type="number" id="quantity" min="1" value="1" size="10" placeholder="Quantity">
                </div>
				<br/>
                <div class="button"><button type="button" onclick="addDishToCart()" style="background: rgb(100, 150, 200)"><span><span>+ Add Dish</span></span></button></div>
				
				<hr/>
				<h4>Items in Cart:</h4>
				<table id="cart-table" style="width:100%;background-color:white;color:black;border:1px solid #cc9f00;display:none;">
					<tr style="background-color:gold;">
						<th>Dish ID</th>
						<th>Dish Name</th>
						<th>Price</th>
						<th>Qty</th>
						<th>Subtotal</th>
						<th>Action</th>
					</tr>
				</table>
				<div id="cart-empty" style="color:gray;font-style:italic;">No items in cart yet</div>
				<div id="cart-summary" style="display:none;margin-top:15px;font-weight:bold;">
					<p>Total Items: <span id="total-items">0</span></p>
					<p>Total Amount: Rs. <span id="total-amount">0</span></p>
				</div>
				
				<hr/>
				<input type="hidden" id="cart-data" name="cart_items" value="">
                <div class="button"><button type="submit" id="submit-btn" style="background: rgb(219, 67, 43)" disabled><span><span>Place Order</span></span></button></div>
            </form>
			
			<script>
			// Store menu items for reference
			var menuItems = {};
			var orderCart = [];
				';
			
				// Fetch all items and store in JavaScript object
				$sql = "Select itemid, itemname, itemprice from item";
				$result = mysqli_query($link, $sql);
				while($row = mysqli_fetch_assoc($result)) {
					echo "menuItems[".$row['itemid']."] = {name: '".$row['itemname']."', price: ".$row['itemprice']."};\n";
				}
			
				echo '
			function addDishToCart() {
				var dishid = document.getElementById("dishid").value;
				var quantity = parseInt(document.getElementById("quantity").value);
				
				if(!dishid || !quantity || quantity < 1) {
					alert("Please enter valid dish ID and quantity");
					return;
				}
				
				if(!menuItems[dishid]) {
					alert("Dish not found. Please enter a valid dish ID");
					return;
				}
				
				// Check if item already in cart
				var existingItem = orderCart.find(item => item.dishid == dishid);
				if(existingItem) {
					existingItem.quantity += quantity;
				} else {
					orderCart.push({
						dishid: dishid,
						quantity: quantity
					});
				}
				
				document.getElementById("dishid").value = "";
				document.getElementById("quantity").value = "1";
				updateCartDisplay();
			}
			
			function removeFromCart(dishid) {
				orderCart = orderCart.filter(item => item.dishid != dishid);
				updateCartDisplay();
			}
			
			function updateCartDisplay() {
				var tableBody = document.getElementById("cart-table");
				var cartEmpty = document.getElementById("cart-empty");
				var cartSummary = document.getElementById("cart-summary");
				var totalItems = 0;
				var totalAmount = 0;
				
				tableBody.innerHTML = "<tr style=\"background-color:gold;\"><th>Dish ID</th><th>Dish Name</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th></tr>";
				
				orderCart.forEach(function(item) {
					var itemData = menuItems[item.dishid];
					var subtotal = itemData.price * item.quantity;
					totalItems += item.quantity;
					totalAmount += subtotal;
					
					var row = "<tr><td>" + item.dishid + "</td><td>" + itemData.name + "</td><td>" + itemData.price + "</td><td>" + item.quantity + "</td><td>" + subtotal + "</td><td><button type=\"button\" onclick=\"removeFromCart(" + item.dishid + ")\">Remove</button></td></tr>";
					tableBody.innerHTML += row;
				});
				
				if(orderCart.length > 0) {
					tableBody.style.display = "table";
					cartEmpty.style.display = "none";
					cartSummary.style.display = "block";
					document.getElementById("total-items").innerText = totalItems;
					document.getElementById("total-amount").innerText = totalAmount;
					document.getElementById("submit-btn").disabled = false;
					document.getElementById("cart-data").value = JSON.stringify(orderCart);
				} else {
					tableBody.style.display = "none";
					cartEmpty.style.display = "block";
					cartSummary.style.display = "none";
					document.getElementById("submit-btn").disabled = true;
					document.getElementById("cart-data").value = "";
				}
			}
			
			// Allow Enter key to add items
			document.getElementById("quantity").addEventListener("keypress", function(event) {
				if(event.key === "Enter") {
					addDishToCart();
				}
			});
			</script>
			';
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
				// Display all placed orders
				$link = mysqli_connect("localhost","root","","hotel_management");
				if($link===false)
				{
					die("ERROR:could not connect.".mysqli_connect_error());
				}
				$sql = "Select fo.Orderid, fo.Itemid, i.itemname, fo.ordcustid, c.cusname, fo.Orderdate, fo.amount 
				        from foodorders fo 
				        join item i on fo.Itemid = i.itemid 
				        join customers c on fo.ordcustid = c.cusid
				        order by fo.Orderid DESC";
				        
				if(mysqli_query($link,$sql)){
					$result=mysqli_query($link,$sql);
					echo "<style>
						table,th,td{
							font-color:#ffffff;
							border:1px solid #cc9f00;
							border-collapse:collapse;
						}
					</style>
					<h3>All Placed Orders</h3>
					<table style='width:100%;background-color:white;color:black;'>
					<tr style='background-color:gold;'>
						<th>Order ID</th>
						<th>Dish Name</th>
						<th>Price</th>
						<th>Customer Name</th>
						<th>Order Date</th>
					</tr>";
					
					while($row=mysqli_fetch_assoc($result))
					{
						echo "<tr>
							<td>".$row['Orderid']."</td>
							<td>".$row['itemname']."</td>
							<td>".$row['amount']."</td>
							<td>".$row['cusname']."</td>
							<td>".$row['Orderdate']."</td>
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
      </div>
    </div>
  </div>
  <!-- footer -->
</div>
</body>
</html>
