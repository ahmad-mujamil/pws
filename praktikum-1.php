<?php

$apiKey = '2089f8aee6b71c25fa4a084f0b814d4c';
$urlProvinsi = 'https://rajaongkir.komerce.id/api/v1/destination/province';
$urlDestinasi = 'https://rajaongkir.komerce.id/api/v1/destination/city/'; 

$ch = curl_init();
curl_setopt_array($ch,[
    CURLOPT_URL => $urlProvinsi,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTPHEADER => [
        'Accept: application/json',
        'key: ' . $apiKey
    ]

    ]);

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) 
    echo $err;

echo $response;

?>