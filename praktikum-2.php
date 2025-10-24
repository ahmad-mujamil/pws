<?php

$apiKey = '2089f8aee6b71c25fa4a084f0b814d4c';
$url = 'https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost';
$detailBarang = [
    "origin" => "206",
    "destination" => "3",
    "weight" => 1000,
    "courier" => "pos:jne:jnt:tiki:sicepat",
    "price" => "lowest"
];
$ch = curl_init();
curl_setopt_array($ch,[
    CURLOPT_URL => $url,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTPHEADER => [
        'Accept: application/json',
        'key: ' . $apiKey
    ],
    CURLOPT_POSTFIELDS => http_build_query($detailBarang)

    ]);

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) 
    echo $err;

echo $response;

?>