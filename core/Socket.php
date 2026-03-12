<?php
namespace Core;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class Socket implements MessageComponentInterface {
    protected $clients;
    protected $userConnections;
    protected $secret;

    public function __construct($secret = null) {
        $this->clients = new \SplObjectStorage;
        $this->userConnections = []; // Map userId => connection
        $this->secret = $secret;
        echo "WebSocket server initialized.\n";
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg, true);

        // Handle JSON commands
        if ($data && isset($data['type'])) {
            switch ($data['type']) {
                case 'register':
                    if (isset($data['user_id'])) {
                        $this->userConnections[$data['user_id']] = $from;
                        echo "User registered: {$data['user_id']} ({$from->resourceId})\n";
                    }
                    break;

                case 'notify':
                    // Check secret for authorization
                    if (isset($data['secret']) && $data['secret'] === $this->secret) {
                        $targetId = $data['target_user_id'] ?? null;
                        $payload = $data['payload'] ?? $data['message'] ?? '';

                        if ($targetId && isset($this->userConnections[$targetId])) {
                            $this->userConnections[$targetId]->send($payload);
                            echo "Notification sent to User {$targetId}\n";
                        } else if (!$targetId) {
                            // Broadcast if no target
                            foreach ($this->clients as $client) {
                                if ($from !== $client) {
                                    $client->send($payload);
                                }
                            }
                            echo "Broadcast notification sent.\n";
                        }
                    } else {
                        echo "Unauthorized notify attempt from {$from->resourceId}\n";
                    }
                    break;
            }
            return;
        }

        // Fallback: Legacy broadcast behavior for simple strings
        $numRecv = count($this->clients) - 1;
        echo sprintf('Connection %d broadcasting message to %d clients' . "\n", $from->resourceId, $numRecv);

        foreach ($this->clients as $client) {
            if ($from !== $client) {
                $client->send($msg);
            }
        }
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        
        // Remove from userConnections mapping
        foreach ($this->userConnections as $userId => $savedConn) {
            if ($savedConn === $conn) {
                unset($this->userConnections[$userId]);
                echo "User {$userId} disconnected.\n";
                break;
            }
        }

        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }
}
