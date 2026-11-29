<?php

$ch = curl_init("https://www.costacoffee.in/");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 40,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CAINFO => "C:/Users/HP/cacert.pem",
    CURLOPT_USERAGENT => "Mozilla/5.0",
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
    CURLOPT_VERBOSE => true,
    CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,
]);

$body = curl_exec($ch);

echo "\n\nRESULTS\n";
echo "HTTP Status: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "HTTP Version: " . curl_getinfo($ch, CURLINFO_HTTP_VERSION) . PHP_EOL;
echo "Primary IP: " . curl_getinfo($ch, CURLINFO_PRIMARY_IP) . PHP_EOL;
echo "Error: " . curl_error($ch) . PHP_EOL;
echo "Bytes: " . strlen((string)$body) . PHP_EOL;

curl_close($ch);

?>
