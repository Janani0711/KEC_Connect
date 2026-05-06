<?php
// includes/send_message.php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/db_connect.php'; 

$response = ['success' => false, 'error' => ''];

if (!isset($_SESSION['user_id'])) {
    $response['error'] = 'User not logged in.';
    echo json_encode($response);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $response['error'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}

$sender_id = $_SESSION['user_id'];
$receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
// 🛑 CRITICAL FIX: Changed variable name to message (from message_content)
$message = trim($_POST['message_content'] ?? '');

if ($receiver_id <= 0 || empty($message)) {
    $response['error'] = 'Missing receiver ID or message content.';
    echo json_encode($response);
    exit;
}

// 🛑 FINAL FIX: Used table name 'chat_messages' and columns 'message' and 'sent_at'
$sql = "INSERT INTO chat_messages (sender_id, receiver_id, message, sent_at) 
        VALUES (?, ?, ?, NOW())";

if ($stmt = $conn->prepare($sql)) {
    // Bind parameters: integer, integer, string
    $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
    
    if ($stmt->execute()) {
        $response['success'] = true;
    } else {
        $response['error'] = 'SQL execution failed: ' . $conn->error;
    }
    $stmt->close();
} else {
    $response['error'] = 'Database query preparation failed.';
}

$conn->close();
echo json_encode($response);
?>