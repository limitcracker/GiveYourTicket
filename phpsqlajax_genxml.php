<?php

require("phpsqlajax_dbinfo.php"); 

// Start XML file, create parent node

$dom = new DOMDocument("1.0");
$node = $dom->createElement("markers");
$parnode = $dom->appendChild($node); 

$dbc = mysqli_connect($host, $username, $password, $database);
if (!$dbc) {  die('Not connected : ' . mysqli_connect_error());} 

// Select all the rows in the markers table
date_default_timezone_set('Europe/Athens');
//$currentDate = date('Y-m-d H:i:s');

$query = sprintf("SELECT * FROM `tickets` WHERE (CURDATE() - date_in < 1) AND (TIMEDIFF(CURTIME(),time_in) < 1.5*60*60)");
//$query = sprintf("SELECT * FROM `ticket` WHERE DATEDIFF(CURDATE(),print_date) < 2 OR TIMEDIFF(CURTIME(),print_time) < 12);
	
$result = mysqli_query($dbc, $query);
if (!$result) {  
  die('Invalid query: ' . mysqli_error($dbc));
} 

header("Content-type: text/xml"); 

// Iterate through the rows, adding XML nodes for each

while ($row = mysqli_fetch_assoc($result)){  
  // ADD TO XML DOCUMENT NODE  
  $node = $dom->createElement("marker");  
  $newnode = $parnode->appendChild($node);  

  $newnode->setAttribute("lat", $row['lat']);  
  $newnode->setAttribute("lng", $row['lng']);  
  $newnode->setAttribute("type", $row['type']);
} 

mysqli_free_result($result);
mysqli_close($dbc);

echo $dom->saveXML();

?>
