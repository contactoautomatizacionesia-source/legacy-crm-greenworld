<?php
$ch = curl_init("http://127.0.0.1:8001/api/get_controller");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => ["Accept: application/json"],
]);
$response = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "HTTP Status: $code" . PHP_EOL;
echo "Response:" . PHP_EOL . substr($response, 0, 1500) . PHP_EOL;
