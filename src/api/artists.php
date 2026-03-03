<?php

if (!isset($_GET['genre']) || !isset($_GET['country'])) {
    http_response_code(400);
    echo json_encode(["error" => "Missing parameters"]);
    exit;
}

$genre = urlencode($_GET['genre']);
$country = urlencode($_GET['country']);

$query = "tag:$genre AND country:$country";

$url = "https://musicbrainz.org/ws/2/artist/?query=" . urlencode($query) . "&fmt=json&limit=10";

$options = [
    "http" => [
        "header" => "User-Agent: MyMusicExplorer/1.0 (contact@email.com)\r\n"
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

header('Content-Type: application/json');
echo $response;
?>