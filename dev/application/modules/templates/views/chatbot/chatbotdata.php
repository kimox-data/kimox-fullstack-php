<script>
    const toggle = document.getElementById('chatbot-toggle');
    const chatbotBox = document.getElementById('chatbot-box');
    const closeBtn = document.getElementById('chatbot-close');
    const sendBtn = document.getElementById('send-btn');
    const input = document.getElementById('user-input');
    const chatBody = document.getElementById('chat-body');

    toggle.onclick = () => chatbotBox.style.display = 'flex';
    closeBtn.onclick = () => chatbotBox.style.display = 'none';

    sendBtn.onclick = sendMessage;
    input.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            sendMessage();
        }
    });
    

    function sendMessage() {
        let message = input.value.trim();
        if (message) {
            chatBody.innerHTML += `<div class="chat-msg user-msg">${message}</div>`;
            input.value = '';

            setTimeout(() => {
                const response = getBotResponse(message.toLowerCase());
                chatBody.innerHTML += `<div class="chat-msg bot-msg">${response}</div>`;
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 800);
        }
    }

    // Ã°Å¸â€˜â€¡ Inject chatbot data from PHP safely using json_encode
    const responses = <?php echo json_encode($chatbot); ?>;

    function getBotResponse(message) {
        if (message.includes("hello") || message.includes("hi") || message.includes("hey")) {
            return "Hello! I'm <b>Syndri</b>, and I am here to assist you on behalf of <b>Buyondo Abdul Hakim</b>. How can I help you today?";
        }
        
        if (message.includes("image") || message.includes("photo") || message.includes("picture") || message.includes("pic")) {
            return "<img src='<?php echo base_url();?>assets/img/profile/<?php echo $home_data['developer_image']; ?>' title='' alt=''><span><b><?php echo $home_data['developer_name']; ?></b></span><br>";
        }

        for (const entry of responses) {
            let keywords = [entry.message, entry.message2, entry.message3];
            for (const keyword of keywords) {
                if (keyword && message.includes(keyword.toLowerCase())) {
                    return entry.reply;
                }
            }
        }

        return "Sorry, I'm still learning. Try asking about Hakim's skills, projects, or contact details!";
    }
</script>
