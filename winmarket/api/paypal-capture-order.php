<?php

require_once "../config/config.php";

$data = json_decode(file_get_contents("php://input"),true);

$orderID = $data['orderID'];

$ch = curl_init();

curl_setopt_array($ch,[

CURLOPT_URL => PAYPAL_API."/v2/checkout/orders/$orderID/capture",

CURLOPT_RETURNTRANSFER => true,

CURLOPT_USERPWD => PAYPAL_CLIENT_ID.":".PAYPAL_SECRET,

CURLOPT_POST => true,

CURLOPT_HTTPHEADER => [
"Content-Type: application/json"
]

]);

$response = curl_exec($ch);

echo $response;