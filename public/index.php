<?php
// API proxy endpoint
$apiUrl = 'https://jsonplaceholder.typicode.com/';

$path = $_GET['path'] ?? 'posts/1';
$url = $apiUrl . $path;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

header('Content-Type: application/json');
echo $response;