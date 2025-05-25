<?php
  // create short variable names
  $sunscreen = $_POST['sunscreen'];
  $lipbalm = $_POST['lipbalm'];
  $moisturizer = $_POST['moisturizer'];
  $cleanser = $_POST['cleanser'];
  $sanitizer = $_POST['sanitizer'];
  $find = $_POST['find'];
?>
<html>
<head>
  <title>Aloe World - Order Results</title>
  <link rel="stylesheet" href="aloe_styles3.css">
</head>
<body>
<h1>Aloe Products</h1>
<h2>Order Results</h2>
<?php

	echo "<p>Order processed at ".date('H:i, jS F Y')."</p>";

	echo "<p>Your order is as follows: </p>";

	$totalqty = 0;
	$totalqty = $sunscreen + $lipbalm + $moisturizer + $cleanser + $sanitizer;
	echo "Items ordered: ".$totalqty."<br />";


	if ($totalqty == 0) {

	  echo "You did not order anything on the previous page!<br />";

	} else {

	  if ($sunscreen > 0) {
		echo $sunscreen." Sunscreen<br />";
	  }

	  if ($lipbalm > 0) {
		echo $lipbalm." LipBalm<br />";
	  }

	  if ($moisturizer > 0) {
		echo $moisturizer." Moisturizer<br />";
	  }
	  
	  if ($cleanser > 0) {
		echo $cleanser." Cleanser<br />";
	  }
	  
	  if ($sanitizer > 0) {
		echo $sanitizer." Sanitizer<br />";
	  }
	}


	$totalamount = 0.00;

	define('Sunscreen_PRICE', 20);
	define('Lipbalm_PRICE', 25);
	define('Moisturizer_PRICE', 40);
	define('Cleanser_PRICE', 24);
	define('Sanitizer_PRICE', 15);
	

	$totalamount = $sunscreen * Sunscreen_PRICE
				 + $lipbalm * Lipbalm_PRICE
				 + $moisturizer * Moisturizer_PRICE+ $cleanser * Cleanser_PRICE+ $sanitizer * Sanitizer_PRICE;
                                                                                             
	echo "Subtotal: $".number_format($totalamount,2)."<br />";

	$taxrate = 0.10;  // local sales tax is 10%
	$totalamount = $totalamount * (1 + $taxrate);
	echo "Total including tax: $".number_format($totalamount,2)."<br />";

	if($find == "a") {
	  echo "<p>Regular customer.</p>";
	} elseif($find == "b") {
	  echo "<p>Customer referred by TV advert.</p>";
	} elseif($find == "c") {
	  echo "<p>Customer referred by phone directory.</p>";
	} elseif($find == "d") {
	  echo "<p>Customer referred by word of mouth.</p>";
	} else {
	  echo "<p>We do not know how this customer found us.</p>";
	}

?>
</body>
</html>
