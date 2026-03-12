<?php

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use Core\Socket;

require dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/core/Socket.php';

$port = defined('SOCKET_PORT') ? SOCKET_PORT : 8080;
$secret = defined('SOCKET_SECRET') ? SOCKET_SECRET : null;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new Socket($secret)
        )
    ),
    $port
);

echo "Starting WebSocket server on port {$port}...\n";
$server->run();
