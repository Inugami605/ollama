<?php
session_start();
include "db.php";

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no');
@ini_set('output_buffering', 'off');
@ini_set('zlib.output_compression', 'off');
while (ob_get_level() > 0) { ob_end_flush(); }
ob_implicit_flush(true);
set_time_limit(0);

//Read incoming message
$user_message = $_POST['message'] ?? '';
if (!$user_message) {
    http_response_code(400);
    exit("Empty message.");
}

// Insert the user's message into messages table
$safe_user_message = $conn->real_escape_string($user_message);
$conn->query("INSERT INTO messages (role, content) VALUES ('user', '{$safe_user_message}')");


$ollama_url = 'http://localhost:11434/api/chat';
$model = 'llama2:7b';

//Get recent context (last 15 messages)
$res = $conn->query("SELECT role, content FROM messages ORDER BY id ASC LIMIT 1000");
$historyRows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

$messages = [];
foreach ($historyRows as $row) {
    $messages[] = [
        'role' => $row['role'],
        'content' => $row['content']
    ];
}

$payload = json_encode([
    'model' => $model,
    'messages' => $messages,
    'stream' => true
]);

$assistantBuffer = '';

$ch = curl_init($ollama_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_TIMEOUT, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, false); 
curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($ch, $data) use (&$assistantBuffer, $conn) {
    
  $lines = preg_split('/\r\n|\n|\r/', trim($data));
    foreach ($lines as $line) {
        if (!$line) continue;
        $json = json_decode($line, true);
        if ($json === null) {
            echo $line;
            flush();
            $assistantBuffer .= $line;
            continue;
        }
        
        $text = '';
        if (isset($json['message']['content'])) {
            $text = $json['message']['content'];
        } elseif (isset($json['content'])) {
            $text = $json['content'];
        } elseif (isset($json['choices']) && is_array($json['choices'])) {
            foreach ($json['choices'] as $choice) {
                if (isset($choice['delta']['content'])) {
                    $text .= $choice['delta']['content'];
                }
            }
        }

        if ($text !== '') {
            echo $text;
            flush();
            $assistantBuffer .= $text;
        }

    }
    return strlen($data);
});

curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo "\n[Stream error: {$err}]";
    flush();
}

if (strlen(trim($assistantBuffer)) > 0) {
    $safe_assistant = $conn->real_escape_string($assistantBuffer);
    $conn->query("INSERT INTO messages (role, content) VALUES ('assistant', '{$safe_assistant}')");
}
exit;
