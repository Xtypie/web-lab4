<?php
header('Content-Type: application/json');
require_once 'ApiClient.php';

$api = new ApiClient();
$url = 'https://api.github.com/topics';
$result = $api->request($url);

echo json_encode($result, JSON_UNESCAPED_UNICODE);
exit;