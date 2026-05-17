<?php
$base = "http://127.0.0.1:8001/api/";
$endpoints = [
    "get_config_featured",
    "get_selections",
    "get_blogs",
    "get_config_banner",
    "get_config_featured_brands",
];

foreach ($endpoints as $ep) {
    $ch = curl_init($base . $ep);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ["Accept: application/json"],
    ]);
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    echo "$ep: HTTP $code" . PHP_EOL;
}
