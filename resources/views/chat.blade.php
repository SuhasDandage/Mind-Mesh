<!doctype html>
<html>
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">

<meta charset="utf-8">
<title>Mind Mesh</title>

<style>
:root {
  --bg: #0f172a;
  --panel: #020617;
  --user: #2563eb;
  --bot: #1e293b;
  --text: #e5e7eb;
  --muted: #94a3b8;
  --border: #1e293b;
}

* { box-sizing: border-box; }

body {
  margin: 0;
  font-family: system-ui, -apple-system, BlinkMacSystemFont;
  background: var(--bg);
  color: var(--text);
  height: 100vh;
  display: flex;
}

#chat {
  width: 100%;
  max-width: 900px;
  margin: auto;
  display: flex;
  flex-direction: column;
  height: 100vh;
}

header {
  padding: 1rem;
  text-align: center;
  border-bottom: 1px solid var(--border);
  font-weight: 600;
}

#conversation {
  flex: 1;
  padding: 1rem;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: .75rem;
}

.message {
  max-width: 75%;
  padding: .75rem 1rem;
  border-radius: 14px;
  line-height: 1.5;
  white-space: pre-wrap;
}

.user {
  align-self: flex-end;
  background: var(--user);
  border-bottom-right-radius: 4px;
}

.bot {
  align-self: flex-start;
  background: var(--bot);
  border-bottom-left-radius: 4px;
}

footer {
  border-top: 1px solid var(--border);
  padding: 1rem;
}

.input-box {
  display: flex;
  gap: .5rem;
}

textarea {
  flex: 1;
  resize: none;
  border-radius: 12px;
  border: 1px solid var(--border);
  background: var(--panel);
  color: var(--text);
  padding: .75rem;
  font-size: 15px;
  height: 48px;
}

textarea:focus {
  outline: none;
  border-color: var(--user);
}

button {
  background: var(--user);
  border: none;
  color: white;
  padding: 0 1.2rem;
  border-radius: 12px;
  cursor: pointer;
  font-weight: 600;
}

button:disabled {
  opacity: .5;
  cursor: not-allowed;
}

#status {
  font-size: 12px;
  color: var(--muted);
  margin-top: .25rem;
}

.typing {
  font-style: italic;
  color: var(--muted);
}
</style>
</head>

<body>

<div id="chat">

<header style="display: flex; align-items: center; gap: 0.5rem;">
    <img src="{{ asset('favicon.svg') }}" alt="Mind Mesh Logo" style="width:32px; height:32px;">
    <span>Mind Mesh</span>
</header>

  <div id="conversation"></div>

  <footer>
    <div class="input-box">
      <textarea id="message" placeholder="Message AI..."></textarea>
      <button id="sendBtn">Send</button>
    </div>
    <div id="status"></div>
  </footer>
</div>

<script>
const sendBtn = document.getElementById('sendBtn');
const messageBox = document.getElementById('message');
const conversation = document.getElementById('conversation');
const status = document.getElementById('status');

sendBtn.onclick = sendMessage;

messageBox.addEventListener('keydown', e => {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    sendMessage();
  }
});

async function sendMessage() {
  const msg = messageBox.value.trim();
  if (!msg) return;

  addMessage('user', msg);
  messageBox.value = '';
  sendBtn.disabled = true;
  setStatus('AI is thinking...');
  showTyping();

  try {
    const res = await fetch('{{ route("chat.send") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ message: msg })
    });

    const data = await res.json();
    removeTyping();

    if (!res.ok) {
      addMessage('bot', 'Error: ' + JSON.stringify(data));
      setStatus('Error');
    } else {
      addMessage('bot', data.reply || 'No reply');
      setStatus('');
    }
  } catch {
    removeTyping();
    addMessage('bot', 'Network error');
    setStatus('Network error');
  }

  sendBtn.disabled = false;
}

function addMessage(role, text) {
  const div = document.createElement('div');
  div.className = `message ${role}`;
  div.textContent = text;
  conversation.appendChild(div);
  conversation.scrollTop = conversation.scrollHeight;
}

function showTyping() {
  const div = document.createElement('div');
  div.className = 'message bot typing';
  div.id = 'typing';
  div.textContent = 'Typing...';
  conversation.appendChild(div);
  conversation.scrollTop = conversation.scrollHeight;
}

function removeTyping() {
  document.getElementById('typing')?.remove();
}

function setStatus(text) {
  status.textContent = text;
}
</script>

</body>
</html>
