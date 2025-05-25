<html>
<head>
  <title>Project Aloe: Product Entry Results</title>
</head>
<body>
<h1>Project Aloe: Product Entry Results</h1>
<?php
  // Create short variable names
  $name = $_POST['name'];
  $description = $_POST['description'];
  $id = $_POST['id'];
  $price = $_POST['price'];
  $category = $_POST['category'];
  $supplier = $_POST['supplier'];

  // Validate form input
  if (!$name || !$description || !$id || !$price || !$category || !$supplier) {
     echo "You have not entered all the required details.<br />"
          ."Please go back and try again.";
     exit;
  }

  // Add slashes if magic quotes are off (optional depending on PHP version)
  if (!get_magic_quotes_gpc()) {
    $name = addslashes($name);
    $description = addslashes($description);
    $id = addslashes($id);
    $price = addslashes($price);
    $category = addslashes($category);
    $supplier = addslashes($supplier);
  }

  // DB connection
  $host = "localhost";
  $user = "aslamks1_Shahira2001";
  $pass = "Eagleraj@72";
  $dbname = "aslamks1_Aloe_DB";

  @ $db = new mysqli($host, $user, $pass, $dbname);

  if (mysqli_connect_errno()) {
     echo "Error: Could not connect to database. Please try again later.";
     exit;
  }

  $query = "INSERT INTO PRODUCTS (PRODUCT_NAME, PRODUCT_DESCRIPTION, PRODUCT_ID, PRODUCT_PRICE,CATEGORY,SUPPLIER) VALUES 
           ('$name', '$description', '$id', '$price','$category', '$supplier')";
  $result = $db->query($query);

  if ($result) {
      echo $db->affected_rows . " product(s) inserted into the database.";
  } else {
      echo "An error has occurred. The item was not added.<br />";
      echo "Error: " . $db->error;
  }

  $db->close();
?>
</body>
</html>

