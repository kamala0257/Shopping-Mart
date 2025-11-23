<?php
// Database connection
$servername = "localhost";
$username = "root"; // change this to your DB username
$password = ""; // change this to your DB password
$dbname = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the data from the POST request
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$mobile_no = $_POST['mobile_no'];
$address_line_1 = $_POST['address_line_1'];
$address_line_2 = $_POST['address_line_2'];
$country = $_POST['country'];
$city = $_POST['city'];
$state = $_POST['state'];
$zip_code = $_POST['zip_code'];
$create_account = isset($_POST['create_account']) ? 1 : 0;
$shipping_address = isset($_POST['shipto']) ? 1 : 0;

$ship_first_name = $shipping_address ? $_POST['ship_first_name'] : NULL;
$ship_last_name = $shipping_address ? $_POST['ship_last_name'] : NULL;
$ship_email = $shipping_address ? $_POST['ship_email']: Null;

 
 
