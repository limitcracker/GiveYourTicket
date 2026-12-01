<?php
	require("phpsqlajax_dbinfo.php");

	$dbc = mysqli_connect($host, $username, $password, $database)
				or die('Error connecting to MySQL server.');
				
	$code = (int)$_GET['code'];
	$latitude = (float)$_GET['latitude'];
	$longitude = (float)$_GET['longitude'];
	$ticket_type = $_GET['ticket_type'];
	$date = $_GET['validation_date_year'] . "-" . $_GET['validation_date_month'] . "-" . $_GET['validation_date_day'];
	$validation_time = $_GET['validation_time'];
	$active = 1;
	
	$query = "INSERT INTO tickets VALUES (?, ?, ?, ?, ?, ?, ?)";
	$stmt = mysqli_prepare($dbc, $query) or die(mysqli_error($dbc));
	mysqli_stmt_bind_param($stmt, "iddsssi", $code, $latitude, $longitude, $ticket_type, $date, $validation_time, $active)
		or die(mysqli_stmt_error($stmt));
	mysqli_stmt_execute($stmt) or die(mysqli_stmt_error($stmt));
	
	mysqli_stmt_close($stmt);
	mysqli_close($dbc);
	
	header('Location: find_ticket.html');
?>