<?php
$name = $_GET["Name"] ?? "";
$city = $_GET["City"] ?? "";
$pincode = $_GET["Pincode"] ?? "";

echo "<h2>Company Details</h2>";

echo "Name: ". $name ."<br>";
echo "City: " . $city . "<br>";
echo "Pincode: " . $pincode;

?>
