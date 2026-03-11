<?php

require_once "../config/database.php";

$payload = json_decode(file_get_contents("php://input"),true);

file_put_contents("../logs/paypal.txt",json_encode($payload).PHP_EOL,FILE_APPEND);

http_response_code(200);