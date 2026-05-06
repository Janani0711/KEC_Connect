<?php
// includes/fetch_messages.php
// Ensure no session_start() here.
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json');

require_once __DIR__ . '/db_connect.php'; 

$response = ['messages' => [], 'error' => null];

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    $response['error'] = 'User not logged in.';
    echo json_encode($response);
    exit;
}

$current_user_id = $_SESSION['user_id'];
$chat_partner_id = isset($_GET['partner_id']) ? (int)$_GET['partner_id'] : 0;

if ($chat_partner_id <= 0) {
    http_response_code(400);
    $response['error'] = 'Invalid chat partner ID provided.';
    echo json_encode($response);
    exit;
}

// 🛑 FINAL FIX: Using AS aliases to map your table columns to the names JavaScript expects.
$sql = "SELECT 
            m.message AS message_content,  /* Maps your 'message' column to 'message_content' */
            m.sent_at AS timestamp,      /* Maps your 'sent_at' column to 'timestamp' */
            m.sender_id,
            u.full_name AS sender_name
        FROM 
            chat_messages m
        JOIN 
            users u ON m.sender_id = u.id
        WHERE 
            (m.sender_id = ? AND m.receiver_id = ?) 
            OR 
            (m.sender_id = ? AND m.receiver_id = ?) 
        ORDER BY 
            m.sent_at ASC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("iiii", $current_user_id, $chat_partner_id, $chat_partner_id, $current_user_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $response['messages'][] = $row;
        }
        $stmt->close();
        
        // Success response: returns the messages array
        echo json_encode($response['messages']);
        
    } else {
        http_response_code(500);
        $response['error'] = 'SQL execution failed: ' . $stmt->error;
        echo json_encode($response);
    }
} else {
    http_response_code(500);
    $response['error'] = 'Database query preparation failed: ' . $conn->error;
    echo json_encode($response);
}

$conn->close();
?>