<?php
// Set headers to allow POST requests and JSON response
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: text/plain');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method Not Allowed";
    exit;
}

// Get form fields
$product_id    = isset($_POST['product_id']) ? $_POST['product_id'] : '';
$quantity      = isset($_POST['quantity']) ? $_POST['quantity'] : '';
$full_name     = isset($_POST['full_name']) ? $_POST['full_name'] : '';
$company_name  = isset($_POST['company_name']) ? $_POST['company_name'] : '';
$contact       = isset($_POST['contact']) ? $_POST['contact'] : '';
$city          = isset($_POST['city']) ? $_POST['city'] : '';
$size          = isset($_POST['size']) ? $_POST['size'] : '';
$message       = isset($_POST['message']) ? $_POST['message'] : '';

// File where data will be stored (Excel can open CSV)
$file = 'form_data.csv';

// Check if file exists to decide adding header
$file_exists = file_exists($file);

// Open file in append mode
$fp = fopen($file, 'a');

// If file is new, write header row
if (!$file_exists) {
    fputcsv($fp, array('Product ID', 'Quantity', 'Full Name', 'Company Name', 'Contact', 'City', 'Size', 'Message', 'Submitted At'));
}

// Write form data as new row
$date = date('Y-m-d H:i:s');
fputcsv($fp, array($product_id, $quantity, $full_name, $company_name, $contact, $city, $size, $message, $date));

fclose($fp);

// Success response
echo "OK";
?>
