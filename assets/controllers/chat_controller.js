import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['messages'];

    connect() {
        this.messagesDiv = this.messagesTarget;
        this.conversationId = window.chatConfig?.conversationId;
        this.isUserAtBottom = true;
        this.newMessageBadge = null;
        this.statusObserver = null;
        this.lastId = 0;
        this.newMessagesCount = 0;

        this.messagesDiv.addEventListener('scroll', () => this.onScroll());

        this.startPolling();

        const form = this.element.querySelector('form');
        if (form) form.addEventListener('submit', e => this.submitForm(e, form));
    }

    disconnect() {
        if (this.pollTimeout) clearTimeout(this.pollTimeout);
        if (this.statusObserver) this.statusObserver.disconnect();
    }

    isAtBottom() {
        return (this.messagesDiv.scrollHeight - this.messagesDiv.scrollTop - this.messagesDiv.clientHeight) < 60;
    }
    onScroll() {
        this.isUserAtBottom = this.isAtBottom();
        if (this.isUserAtBottom && this.newMessageBadge) {
            this.newMessageBadge.remove();
            this.newMessageBadge = null;
            this.newMessagesCount = 0;
        }

        if (this.statusObserver && this.isUserAtBottom) {
            this.observeLastMessage();
        }
    }

    scrollToBottom() {
        requestAnimationFrame(() => {
            this.messagesDiv.scrollTop = this.messagesDiv.scrollHeight;
            if (this.newMessageBadge) {
                this.newMessageBadge.remove();
                this.newMessageBadge = null;
                this.newMessagesCount = 0;
            }
        });
    }

    scrollToBottomIfNeeded() {
        if (this.isUserAtBottom) this.scrollToBottom();
    }

    scrollWithImages() {
        const images = [...this.messagesDiv.querySelectorAll('img')].filter(img => !img.dataset.scrolled);
        images.forEach(img => img.dataset.scrolled = 'true');

        if (!images.length) return this.scrollToBottomIfNeeded();

        let loaded = 0;
        for (const img of images) {
            if (img.complete) loaded++;
            else {
                img.addEventListener('load', () => { loaded++; if (loaded === images.length) this.scrollToBottomIfNeeded(); });
                img.addEventListener('error', () => { loaded++; if (loaded === images.length) this.scrollToBottomIfNeeded(); });
            }
        }
        if (loaded === images.length) this.scrollToBottomIfNeeded();
    }

    showNewMessageBadge() {
        const text = `${this.newMessagesCount} nouveau(x) message(s)`;
        if (this.newMessageBadge) {
            this.newMessageBadge.textContent = text;
            return;
        }
        this.newMessageBadge = document.createElement('div');
        this.newMessageBadge.textContent = text;
        this.newMessageBadge.className = 'position-sticky start-50 translate-middle-x px-3 py-1 bg-primary text-white rounded-pill shadow z-3';
        this.newMessageBadge.style.top = '20px';
        this.newMessageBadge.style.cursor = 'pointer';
        this.newMessageBadge.style.width = 'fit-content';
        this.newMessageBadge.style.margin = '0 auto';
        this.newMessageBadge.addEventListener('click', () => this.scrollToBottom());
        this.messagesDiv.prepend(this.newMessageBadge);
    }
    startPolling() {
        this.poll();
    }
    poll() {
        fetch(`/chat/${this.conversationId}/poll?lastId=${this.lastId}`)
            .then(r => r.ok ? r.text() : '')
            .then(html => {
                if (html.trim()) this.insertMessages(html);
                this.pollTimeout = setTimeout(() => this.poll(), 4000);
            })
            .catch(() => {
                this.pollTimeout = setTimeout(() => this.poll(), 8000);
            });
    }
    insertMessages(html) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        let hasNewerMessage = false;
        let incomingCount = 0;

        for (const msgEl of doc.body.querySelectorAll('[id^="message-"]')) {
            const id = parseInt(msgEl.id.replace('message-', ''), 10);
            if (id > this.lastId) {
                this.messagesDiv.appendChild(msgEl);
                this.lastId = id;
                hasNewerMessage = true;

                if (msgEl.dataset.mine !== "true") {
                    incomingCount++;
                }
            }
        }

        if (hasNewerMessage) {
            const lastMessage = [...this.messagesDiv.querySelectorAll('[id^="message-"]')].pop();
            [...this.messagesDiv.querySelectorAll('[data-status-for]')].forEach(div => {
                if (!lastMessage.contains(div)) div.remove();
            });

            if (this.isUserAtBottom) {
                this.scrollWithImages();
            } else if (incomingCount > 0) {
                this.newMessagesCount += incomingCount;
                this.showNewMessageBadge();
            }

            this.observeLastMessage();
        }
    }

    observeLastMessage() {
        const lastMessage = [...this.messagesDiv.querySelectorAll('[id^="message-"]')].pop();
        if (!lastMessage || lastMessage.dataset.mine !== "true") return;

        const statusDiv = lastMessage.querySelector('[data-status-for]');
        if (!statusDiv) return;

        if (!this.statusObserver) {
            this.statusObserver = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && this.isUserAtBottom) this.updateLastMessageStatus();
                });
            }, { root: this.messagesDiv, threshold: 0.8 });
        } else {
            this.statusObserver.disconnect();
        }

        this.statusObserver.observe(lastMessage);

        if (this.isUserAtBottom) this.updateLastMessageStatus();
    }

    updateLastMessageStatus() {
        const lastMessage = [...this.messagesDiv.querySelectorAll('[id^="message-"]')].pop();
        if (!lastMessage || lastMessage.dataset.mine !== "true") return;

        const statusDiv = lastMessage.querySelector('[data-status-for]');
        if (!statusDiv || statusDiv.dataset.updated === "true") return;

        fetch(`/chat/${this.conversationId}/last-status`)
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (!data || !data.id) return;
                statusDiv.textContent = data.isRead ? `Vu à ${data.readAt ?? '...'}` : 'Envoyé';
                statusDiv.dataset.updated = "true";
            });
    }

    submitForm(event, form) {
        event.preventDefault();
        const data = new FormData(form);
        const action = form.getAttribute('action');

        fetch(action, { method: 'POST', body: data })
            .then(r => r.ok ? r.text() : '')
            .then(html => {
                if (!html.trim()) return;
                this.insertMessages(html);
                form.reset();
                this.scrollToBottom();
            });
    }
}
