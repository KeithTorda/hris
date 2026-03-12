<?php

namespace App\Helpers;

/**
 * SocketClient - A helper to send real-time notifications from PHP to the WebSocket server.
 */
class SocketClient {
    private $host;
    private $port;
    private $secret;

    public function __construct() {
        $this->host = '127.0.0.1'; // Use local loopback to reach the server
        $this->port = defined('SOCKET_PORT') ? SOCKET_PORT : 8080;
        $this->secret = defined('SOCKET_SECRET') ? SOCKET_SECRET : null;
    }

    public function send($message, $targetUserId = null, $title = "New Alert", $type = 'system', $referenceId = null, $notificationId = null) {
        if (!$this->secret) return false;

        $payload = [
            'type' => 'notify',
            'secret' => $this->secret,
            'target_user_id' => $targetUserId,
            'message' => $message, // Backward compatibility for simple consumers
            'payload' => json_encode([
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'reference_id' => $referenceId,
                'notification_id' => $notificationId
            ])
        ];

        return $this->dispatch(json_encode($payload));
    }

    /**
     * Internal method to open a brief socket connection and send the payload
     */
    private function dispatch($payload) {
        $socket = @fsockopen($this->host, $this->port, $errno, $errstr, 2);
        if (!$socket) {
            // Server might be down, fail silently or log
            error_log("SocketClient: Could not connect to {$this->host}:{$this->port} - $errstr ($errno)");
            return false;
        }

        // We prepare a simple WebSocket upgrade header and frame to talk to Ratchet
        $key = base64_encode(random_bytes(16));
        $header = "GET / HTTP/1.1\r\n";
        $header .= "Host: {$this->host}\r\n";
        $header .= "Upgrade: websocket\r\n";
        $header .= "Connection: Upgrade\r\n";
        $header .= "Sec-WebSocket-Key: $key\r\n";
        $header .= "Sec-WebSocket-Version: 13\r\n\r\n";

        fwrite($socket, $header);
        $response = fread($socket, 1500); // Wait for handshake response

        if (strpos($response, '101 Switching Protocols') === false) {
            fclose($socket);
            return false;
        }

        // Encode and send the frame
        $frame = $this->encodeFrame($payload);
        fwrite($socket, $frame);
        
        fclose($socket);
        return true;
    }

    private function encodeFrame($data) {
        $len = strlen($data);
        if ($len <= 125) {
            $header = pack('C2', 0x81, $len | 0x80);
        } elseif ($len <= 65535) {
            $header = pack('C4', 0x81, 126 | 0x80, ($len >> 8) & 0xFF, $len & 0xFF);
        } else {
            return false;
        }
        
        $mask = random_bytes(4);
        $header .= $mask;
        
        $masked_data = '';
        for ($i = 0; $i < $len; $i++) {
            $masked_data .= $data[$i] ^ $mask[$i % 4];
        }
        
        return $header . $masked_data;
    }
}
