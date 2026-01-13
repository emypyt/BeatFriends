<?php
$host = "127.0.0.1";
$port = 8080;

$fp = stream_socket_client("tcp://$host:$port", $errno, $errstr, 2);
if (!$fp) {
    echo "Erreur: $errstr ($errno)\n";
} else {
    fwrite($fp, "ping\n");
    echo fread($fp, 1024);
    fclose($fp);
}
