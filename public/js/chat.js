/**
 * Gatherly Chat Manager
 * Gere a lógica de envio, receção e renderização de mensagens.
 */
class ChatManager {
    constructor(config) {
        this.eventId = config.eventId;
        this.currentUserId = config.currentUserId;
        this.userProfileImage = config.userProfileImage;
        this.userName = config.userName;
        
        // Elementos do DOM
        this.messagesContainer = document.getElementById('chat-messages');
        this.chatForm = document.getElementById('chat-form');
        this.messageInput = document.getElementById('message-input');

        this.init();
    }

    init() {
        this.scrollToBottom();
        this.setupEventListeners();
        this.setupPusher();
    }

    scrollToBottom() {
        if (this.messagesContainer) {
            this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
        }
    }

    setupEventListeners() {
        this.chatForm.addEventListener('submit', (e) => this.handleSendMessage(e));
    }

    setupPusher() {
        if (typeof Echo !== 'undefined') {
            Echo.private(`chat.${this.eventId}`)
                .listen('.message.sent', (e) => {

                    if (e.message.user_id === this.currentUserId) {
                        return;
                    }
                    
                    console.log('Nova mensagem de outro utilizador:', e.message);
                    this.appendMessage(e.message);
                });
        } else {
            console.error('Laravel Echo não está carregado.');
        }
    }

    async handleSendMessage(e) {
        e.preventDefault();
        
        const content = this.messageInput.value.trim();
        if (!content) return;

        // 1. Limpar input imediatamente 
        this.messageInput.value = '';

        // 2. Criar objeto de mensagem temporário para mostrar já
        const tempMessage = {
            id: 'temp-' + Date.now(),
            user_id: this.currentUserId,
            content: content,
            created_at: new Date().toISOString(),
            user: {
                name: this.userName,
                profile_picture: this.userProfileImage
            }
        };

        // 3. Adicionar visualmente 
        this.appendMessage(tempMessage);

        // 4. Enviar para o servidor
        try {
            await axios.post(`/events/${this.eventId}/chat/send`, {
                content: content
            });
        } catch (error) {
            console.error('Erro ao enviar:', error);
            alert('Falha ao enviar mensagem. Verifica a tua conexão.');
        }
    }

    appendMessage(message) {
        const isMe = message.user_id === this.currentUserId;
        
        const alignClass = isMe ? 'justify-content-end' : 'justify-content-start';
        const bgClass = isMe ? 'bg-primary text-white' : 'bg-white text-dark';
        
        // Lógica de Avatar
        let avatarHtml = '';
        if (!isMe) {
            const userImg = message.user && message.user.profile_picture 
                ? `/storage/${message.user.profile_picture}` 
                : 'https://placehold.co/40x40?text=?';
            
            const profileUrl = `/users/${message.user.id}`;

            avatarHtml = `
                <a href="${profileUrl}" class="text-decoration-none">
                    <img src="${userImg}" 
                         class="rounded-circle me-2 object-fit-cover shadow-sm hover-scale" 
                         width="35" height="35" 
                         data-bs-toggle="tooltip" 
                         title="Ver perfil de ${message.user ? message.user.name : 'Utilizador'}">
                </a>
            `;
        }

        // Lógica de Nome
        let nameHtml = '';
        if (!isMe) {
            const name = message.user ? message.user.name : 'Desconhecido';
            nameHtml = `<div class="small fw-bold mb-1 text-secondary" style="font-size: 0.75rem;">${name}</div>`;
        }

        // Formatar hora
        const date = new Date(message.created_at);
        const timeString = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        const html = `
            <div class="d-flex mb-3 ${alignClass} animate__animated animate__fadeIn">
                ${avatarHtml}
                <div class="p-3 rounded-4 shadow-sm ${bgClass}" style="max-width: 75%; min-width: 100px;">
                    ${nameHtml}
                    <div class="text-break">${this.escapeHtml(message.content)}</div>
                    <div class="text-end mt-1" style="font-size: 0.7rem; opacity: 0.7;">
                        ${timeString}
                    </div>
                </div>
            </div>
        `;

        this.messagesContainer.insertAdjacentHTML('beforeend', html);
        this.scrollToBottom();
    }

    escapeHtml(text) {
        if (!text) return text;
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
}

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    const chatContainer = document.getElementById('chat-app-container');
    if (chatContainer) {
        const config = {
            eventId: parseInt(chatContainer.dataset.eventId),
            currentUserId: parseInt(chatContainer.dataset.userId),
            userProfileImage: chatContainer.dataset.userImage,
            userName: chatContainer.dataset.userName
        };
        
        new ChatManager(config);
    }
});