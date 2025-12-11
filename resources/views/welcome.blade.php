<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Real-Time Messages</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: system-ui, sans-serif; margin: 20px; }
        #messages { border: 1px solid #ccc; padding: 10px; height: 300px; overflow-y: auto; margin-bottom: 20px;color: #000; }
        .msg { margin-bottom: 8px; }
        .msg span.meta { color: #777; font-size: 0.8rem; }
        form { display: flex; gap: 10px; }
        input[type="number"], input[type="text"] { flex: 1; padding: 6px; }
        button { padding: 6px 12px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Real-Time Message Board</h1>

<div id="messages"></div>

<form id="message-form">
    <input type="number" id="sender_id" placeholder="Your sender_id (e.g. 1)" required>
    <input type="text" id="message" placeholder="Type a message..." required>
    <button type="submit">Send</button>
</form>

<!-- Pusher JS CDN -->
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>

<script>
    Pusher.logToConsole = true; 
    // --- Setup Pusher client ---
    const pusher = new Pusher("{{ config('broadcasting.connections.pusher.key') }}", {
        cluster: "{{ config('broadcasting.connections.pusher.options.cluster') ?? env('PUSHER_APP_CLUSTER') }}",
        encrypted: true,
    });

    const channel = pusher.subscribe('messages.channel');

    channel.bind('message.received', function(data) {
        const container = document.getElementById('messages');
        const div = document.createElement('div');
        div.className = 'msg';
        div.innerHTML = `
            <strong>#${data.id}</strong> 
            <span class="meta">from sender ${data.sender_id}</span>: 
            ${data.message}
        `;
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    });

    // --- Handle form submission: call POST /api/messages ---
    const form = document.getElementById('message-form');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const senderIdInput = document.getElementById('sender_id');
        const messageInput  = document.getElementById('message');

        const payload = {
            sender_id: parseInt(senderIdInput.value),
            message: messageInput.value,
        };

        try {
            const res = await fetch('/api/messages', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });

            if (!res.ok) {
                console.error('Error sending message:', await res.text());
                alert('Error sending message (see console).');
                return;
            }

            // Clear message field on success
            messageInput.value = '';
        } catch (err) {
            console.error(err);
            alert('Network error.');
        }
    });
</script>

</body>
</html>
