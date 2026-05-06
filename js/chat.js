// This file should be correct from the previous steps.
// Make sure it exists and has content.
$(document).ready(function() {
    const chatBox = $('#chat-box');
    const messageInput = $('#message-input');
    const chatForm = $('#chat-form');

    function fetchMessages() {
        $.ajax({
            url: 'includes/fetch_messages.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                chatBox.html('');
                data.forEach(function(message) {
                    let messageClass = message.sender_id == myUserId ? 'sent' : 'received';
                    let messageHtml = `<div class="message-bubble ${messageClass}"><p>${message.message}</p></div>`;
                    chatBox.append(messageHtml);
                });
                chatBox.scrollTop(chatBox[0].scrollHeight);
            }
        });
    }

    chatForm.on('submit', function(e) {
        e.preventDefault();
        let message = messageInput.val();
        if (message.trim() === '') return;

        $.ajax({
            url: 'includes/send_message.php',
            method: 'POST',
            data: { message: message },
            success: function() {
                messageInput.val('');
                fetchMessages();
            }
        });
    });

    fetchMessages();
    setInterval(fetchMessages, 3000);
});