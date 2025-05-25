<html>
<head>
  <title>Aloe Cosmetics Search Results</title>
</head>
<body>
<h1>Aloe Cosmetics Search Results</h1>
<?php
  // create short variable names
  $searchtype=$_POST['searchtype'];
  $searchterm=trim($_POST['searchterm']);

  if (!$searchtype || !$searchterm) {
     echo 'You have not entered search details.  Please go back and try again.';
     exit;
  }

  if (!get_magic_quotes_gpc()){
    $searchtype = addslashes($searchtype);
    $searchterm = addslashes($searchterm);
  }

// DB connection
  $host = "localhost";
  $user = "aslamks1_Shahira2001";
  $pass = "Eagleraj@72";
  $dbname = "aslamks1_Aloe_DB";

  @ $db = new mysqli($host, $user, $pass, $dbname);

  if (mysqli_connect_errno()) {
     echo 'Error: Could not connect to database.  Please try again later.';
     exit;
  }

  $query = "SELECT * FROM PRODUCTS WHERE $searchtype LIKE '%$searchterm%'";
  $result = $db->query($query);

  $num_results = $result->num_rows;

  echo "<p>Number of products found: " . $num_results . "</p>";

  for ($i = 0; $i < $num_results; $i++) {
      $row = $result->fetch_assoc();
      echo "<p><strong>" . ($i + 1) . ". Product Name: ";
      echo htmlspecialchars(stripslashes($row['PRODUCT_NAME']));
      echo "</strong><br />Category: ";
      echo htmlspecialchars(stripslashes($row['CATEGORY']));
      echo "<br />Description: ";
      echo htmlspecialchars(stripslashes($row['PRODUCT_DESCRIPTION']));
      echo "<br />Price: $";
      echo htmlspecialchars(stripslashes($row['PRODUCT_PRICE']));
      echo "</p>";
  }

  $result->free();
  $db->close();

?>
</body>
</html>
