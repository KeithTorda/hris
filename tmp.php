<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance();
$db->query("SHOW COLUMNS FROM employees");
$res = $db->resultSet();
foreach($res as $r) {
    echo $r->Field . "\n";
}
