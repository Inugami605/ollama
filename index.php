<?php 
session_start();

include "db.php";

//Load all messages 
$res = $conn->query("SELECT role, content FROM messages ORDER BY id ASC");
$messages = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Ollama Chatbot</title>
    <link rel="stylesheet" href="Style.css" />
    <style>
        
        .chat-container { max-width: 720px; margin: 24px auto; padding: 16px; background:#fff; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,0.1);}
        .chat-box { max-height: 400px; overflow:auto; border:1px solid #eee; padding: 12px; border-radius:6px; background:#fafafa; }
        .user { text-align: right; margin:8px 0; color:#111; }
        .bot { text-align: left; margin:8px 0; color:#0b63ff; }
        #chat-form { display:flex; gap:8px; margin-top:12px; }
        #user-input { flex:1; padding:8px; border-radius:6px; border:1px solid #ccc; }
        button { padding:8px 12px; border-radius:6px; }
    </style>
</head>
<body>
    <div class="chat-container">
        <h2>Welcome</h2>
       
        <a href="logout.php" class="logout">logout</a>

        <div class="quick-buttons" style="margin-bottom:12px;">
            <button onclick="quickChat('How can i help you today?')">How can i help you today?</button>
            <button onclick="quickChat('Steps in enrollment')">Steps in enrollment</button>
            <button onclick="quickChat('TOR Requirements?')">TOR Requirements?</button>
        </div>

        <div id="chat-box" class="chat-box">
            <?php if (!empty($messages)): ?>
                <?php foreach($messages as $m): ?>
                    <div class="<?php echo htmlspecialchars($m['role']); ?>">
                        <?php echo nl2br(htmlspecialchars($m['content'])); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <form id="chat-form">
            <input type="text" id="user-input" placeholder="Type your message..." autocomplete="off" required />
            <button type="submit">SEND</button>
        </form>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const form = document.getElementById('chat-form');
        const userInput = document.getElementById('user-input');

        function addMessage(role, text, append = true){
            if (!text && !append) return;
            if (append) {
                const div = document.createElement('div');
                div.className = role;
                div.textContent = text;
                chatBox.appendChild(div);
            } else {
                const children = chatBox.children;
                if (children.length === 0) {
                    const div = document.createElement('div');
                    div.className = role;
                    div.textContent = text;
                    chatBox.appendChild(div);
                } else {
                    const last = chatBox.lastElementChild;
                    if (last && last.className === role) {
                        last.textContent = last.textContent + text;
                    } else {
                        const div = document.createElement('div');
                        div.className = role;
                        div.textContent = text;
                        chatBox.appendChild(div);
                    }
                }
            }
            
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function quickChat(text) {
            userInput.value = text;
            form.dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}));
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = userInput.value.trim();
            if (!msg) return;
            userInput.value = '';

            //show user message
            addMessage('user', msg);
            addMessage('bot', '', true);

            
            const res = await fetch('chat_stream.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ message: msg })
            });

            if (!res.ok) {
                addMessage('bot', '\n[Error: ' + res.status + ' ' + res.statusText + ']', false);
                return;
            }

            
            const reader = res.body.getReader();
            const decoder = new TextDecoder();
            while (true) {
                const { done, value } = await reader.read();
                if (done) break;
                const chunk = decoder.decode(value, { stream: true });
                addMessage('bot', chunk, false);
            }
        });
    </script>
</body>
</html>
