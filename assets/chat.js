"use strict";
const chatPanel = document.getElementById('chat-panel');
const chatToggle = document.getElementById('chat-toggle');
const chatClose = document.getElementById('chat-close');
const chatForm = document.getElementById('chat-form');
const chatMessages = document.getElementById('chat-messages');

function setChatOpen(open) {
    chatPanel.hidden = !open;
    chatToggle.setAttribute('aria-expanded', String(open));
    if (open) document.getElementById('chat-question').focus();
}

function addChatMessage(text, role) {
    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble ' + role;
    bubble.textContent = text;
    chatMessages.append(bubble);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    return bubble;
}

chatToggle.addEventListener('click', () => setChatOpen(chatPanel.hidden));
chatClose.addEventListener('click', () => setChatOpen(false));
chatForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const field = document.getElementById('chat-question');
    const question = field.value.trim();
    if (!question) return;
    addChatMessage(question, 'user');
    field.value = '';
    const submit = chatForm.querySelector('button');
    submit.disabled = true;
    const waiting = addChatMessage('Đang tìm thông tin…', 'bot');
    try {
        const body = new FormData(chatForm);
        body.set('question', question);
        const response = await fetch('chat.php', { method: 'POST', body });
        const result = await response.json();
        waiting.textContent = response.ok ? result.answer : (result.error || 'Không thể trả lời lúc này.');
    } catch {
        waiting.textContent = 'Không thể kết nối. Vui lòng thử lại sau.';
    } finally {
        submit.disabled = false;
        field.focus();
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
});
