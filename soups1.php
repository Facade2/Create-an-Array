<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>NO soupp for you!</title>
</head>
<h1>Mmmmm. soup </h1>
<body>
<?php // Script 7.1 - soups1.php
/* This script creates and prints out an array. */
// Address error management, if you want.

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!

//creathe the array:
$soups= [
	'monday' => 'clam chowder',
	'Tuesday' => 'White Chicken Chili',
	'Wednesday' => 'Vegetarian',
	'Thrusday' => 'Posole',
	'Friday' => 'Mole',
	'Saturday' => 'Caldo',
	'Sunday' => 'Vegetarian',
];


//try to print the array
print "<p>$soups</p>";

//print the contents fo the aryy:

print_r($soups);
?>
</body>
</html>