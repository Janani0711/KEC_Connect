<?php
// chat.php
include 'includes/header.php';
require_once __DIR__ . '/includes/db_connect.php'; 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: login.php?error=You must be logged in to chat.");
    exit;
}

$current_user_id = $_SESSION['user_id'];
$current_user_type = $_SESSION['user_type'];

// --- Get List of Potential Chat Partners ---
// Fetch all users *except* the currently logged-in user.
$sql_partners = "SELECT id, full_name, user_type FROM users WHERE id != ?";
$partners = [];

if ($stmt_partners = $conn->prepare($sql_partners)) {
    $stmt_partners->bind_param("i", $current_user_id);
    $stmt_partners->execute();
    $result_partners = $stmt_partners->get_result();
    while ($row = $result_partners->fetch_assoc()) {
        $partners[] = $row;
    }
    $stmt_partners->close();
}

// --- Determine Current Partner ---
// The ID of the user we are currently chatting with
$chat_partner_id = isset($_GET['partner_id']) ? (int)$_GET['partner_id'] : 0;
$chat_partner_name = "Select a Partner";

if ($chat_partner_id > 0) {
    // Find the name of the selected partner
    foreach ($partners as $partner) {
        if ($partner['id'] == $chat_partner_id) {
            $chat_partner_name = htmlspecialchars($partner['full_name']);
            break;
        }
    }
}
// 🛑 Line 93 is safely inside the PHP block. 🛑
?>

<div class="chat-container">
    <div class="chat-sidebar card">
        <h3><i class="fas fa-users"></i> Available Connections</h3>
        <div class="partner-list">
            <?php if (empty($partners)): ?>
                <p style="text-align: center; color: #888;">No other users found.</p>
            <?php endif; ?>
            <?php foreach ($partners as $partner): ?>
                <a href="chat.php?partner_id=<?php echo $partner['id']; ?>" 
                   class="partner-item <?php echo ($partner['id'] == $chat_partner_id) ? 'active' : ''; ?>">
                    <span class="partner-type <?php echo $partner['user_type']; ?>">
                        <?php echo ucfirst($partner['user_type'][0]); ?>
                    </span>
                    <?php echo htmlspecialchars($partner['full_name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="chat-main">
        <div class="card chat-header">
            <h4><i class="fas fa-comments"></i> Chat with: <?php echo $chat_partner_name; ?></h4>
        </div>
        
        <?php if ($chat_partner_id > 0): ?>
            <div class="chat-messages" id="chat-messages">
                <p style="text-align: center; color: #888; margin-top: 50px;">Loading messages...</p>
            </div>

            <div class="chat-input card">
                <form id="message-form">
                    <input type="hidden" name="receiver_id" id="receiver-id" value="<?php echo $chat_partner_id; ?>">
                    <input type="text" name="message_content" id="message-content" placeholder="Type your message..." required>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send</button>
                </form>
            </div>
        <?php else: ?>
             <div class="card" style="text-align: center; padding: 100px 20px;">
                <p style="font-size: 1.2em; color: var(--primary-blue);">Please select a connection from the left sidebar to start chatting.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // 🛑 CRITICAL FIX: Define the current user ID directly from PHP session for reliable comparison.
    const currentUserId = <?php echo $_SESSION['user_id']; ?>; 

    const receiverIdElement = document.getElementById('receiver-id');
    const chatPartnerId = receiverIdElement ? receiverIdElement.value : 0;
    const chatMessagesDiv = document.getElementById('chat-messages');

    function fetchMessages() {
        if (chatPartnerId == 0) return; 

        fetch('includes/fetch_messages.php?partner_id=' + chatPartnerId)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok. Status: ' + response.status);
                }
                const contentType = response.headers.get("content-type");
                
                if (contentType && contentType.indexOf("application/json") !== -1) {
                    return response.json();
                } else {
                     return response.text().then(text => {
                        console.error("Server Response (Non-JSON):", text);
                        chatMessagesDiv.innerHTML = '<p style="color: red; text-align: center;">Raw Server Error Detected. See console for details.</p>';
                        throw new Error('Server returned non-JSON data.');
                    });
                }
            })
            .then(messages => {
                if (!Array.isArray(messages)) {
                    if (messages && messages.error) {
                        chatMessagesDiv.innerHTML = '<p style="color: red; text-align: center;">Error: ' + messages.error + '</p>';
                    }
                    return;
                }
                
                chatMessagesDiv.innerHTML = '';
                
                // 🛑 CRITICAL FIX: Ensure rendering loop runs only if messages is an array.
                messages.forEach(msg => {
                    const msgElement = document.createElement('div');
                    msgElement.classList.add('chat-message');
                    
                    // The comparison must use the pure numeric ID for alignment.
                    if (msg.sender_id == currentUserId) {
                         msgElement.classList.add('sent');
                    } else {
                         msgElement.classList.add('received');
                    }
                    
                    // 🛑 The rendering must use the AS aliases: message_content and timestamp.
                    msgElement.innerHTML = `
                        <div class="message-bubble">
                            <span class="sender-name">${msg.sender_name}</span>
                            <p>${msg.message_content}</p> 
                            <span class="timestamp">${new Date(msg.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                        </div>
                    `;
                    chatMessagesDiv.appendChild(msgElement);
                });
                chatMessagesDiv.scrollTop = chatMessagesDiv.scrollHeight; 
            })
            .catch(error => {
                console.error('Fetch error:', error);
                // Only show a general error if no messages were loaded previously
                if (chatMessagesDiv.innerHTML === '') {
                     chatMessagesDiv.innerHTML = '<p style="color: red; text-align: center;">Could not load messages. Check console.</p>';
                }
            });
    }

    // Function to send a message (left unchanged)
    document.getElementById('message-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const messageContent = document.getElementById('message-content').value;
        const receiverId = document.getElementById('receiver-id').value;

        if (messageContent.trim() === '') return;

        fetch('includes/send_message.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `receiver_id=${receiverId}&message_content=${encodeURIComponent(messageContent)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message-content').value = ''; 
                fetchMessages(); 
            } else {
                alert('Failed to send message: ' + data.error);
            }
        })
        .catch(error => console.error('Error sending message:', error));
    });

    if (chatPartnerId > 0) {
        fetchMessages();
        setInterval(fetchMessages, 3000); 
    }
</script>
<style>
    .chat-container { display: flex; max-width: 1200px; margin: 20px auto; gap: 20px; }
    .chat-sidebar { flex: 1; min-width: 250px; padding: 15px; }
    .chat-main { flex: 3; display: flex; flex-direction: column; }
    .partner-list a { display: block; padding: 10px; border-radius: 5px; margin-bottom: 5px; text-decoration: none; color: #333; transition: background-color 0.2s; }
    .partner-list a:hover { background-color: #f0f0f0; }
    .partner-list a.active { background-color: var(--primary-blue); color: white; }
    .partner-type { display: inline-block; width: 25px; height: 25px; line-height: 25px; text-align: center; border-radius: 50%; font-weight: bold; margin-right: 10px; color: white; font-size: 0.8em; }
    .partner-type.alumni { background-color: var(--secondary-gold); }
    .partner-type.senior { background-color: var(--success-green); }
    .partner-type.junior { background-color: var(--error-red); }

    .chat-header { padding: 10px 15px; margin-bottom: 15px; }
    .chat-messages { flex-grow: 1; padding: 20px; background-color: #fff; border-radius: 12px; margin-bottom: 15px; overflow-y: auto; max-height: 60vh; border: 1px solid #eee;}
    .chat-message { display: flex; margin-bottom: 10px; }
    .chat-message.sent { justify-content: flex-end; }
    .chat-message.received { justify-content: flex-start; }
    .message-bubble { max-width: 70%; padding: 10px 15px; border-radius: 15px; position: relative; }
    .chat-message.sent .message-bubble { background-color: var(--primary-blue); color: white; border-bottom-right-radius: 0; }
    .chat-message.received .message-bubble { background-color: #e2e2e2; color: #333; border-bottom-left-radius: 0; }
    .sender-name { font-weight: bold; font-size: 0.8em; margin-bottom: 3px; display: block; }
    .chat-message.sent .sender-name { color: #fff; }
    .chat-message.received .sender-name { color: var(--primary-blue); }
    .timestamp { font-size: 0.7em; color: #aaa; margin-top: 5px; display: block; text-align: right; }
    .chat-message.sent .timestamp { color: rgba(255, 255, 255, 0.7); }

    .chat-input { display: flex; padding: 10px; }
    #message-form { display: flex; width: 100%; gap: 10px; }
    #message-content { flex-grow: 1; padding: 10px; border: 1px solid #ccc; border-radius: 20px; }
    .chat-input button { padding: 10px 20px; border-radius: 20px; }
</style>

<?php include 'includes/footer.php'; ?>