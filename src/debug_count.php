<?php
try {
    $pdo=new PDO('mysql:host=admin.sachapitalot.dev;dbname=BeatFriends;charset=utf8','collegue','BeatMDP64@');
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "publications=".$pdo->query('SELECT COUNT(*) FROM Publication')->fetchColumn();
} catch (Exception $e) {
    echo "ERR: " . $e->getMessage();
}
