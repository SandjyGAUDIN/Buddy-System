import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['body', 'messages', 'input', 'suggestions'];

    toggle() {
        this.bodyTarget.classList.toggle('d-none');
    }

    send() {
        const message = this.inputTarget.value.trim();
        if (!message) return;

        this.addMessage('Vous', message);
        this.inputTarget.value = '';

        fetch('/chatbot/message', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message })
        })
            .then(res => res.json())
            .then(data => this.addMessage('Bot', data.response))
            .catch(() =>
                this.addMessage('Bot', 'Une erreur est survenue')
            );
    }

    selectSuggestion(event) {
        const question = event.currentTarget.dataset.question;
        this.inputTarget.value = question;

        this.send();
    }

    hideSuggestions() {
        if (this.hasSuggestionsTarget) {
            this.suggestionsTarget.remove();
        }
    }

    addMessage(author, text) {
        this.messagesTarget.insertAdjacentHTML(
            'beforeend',
            `<div class="mb-2">
                <strong>${author} :</strong><br>${text}
             </div>`
        );

        this.messagesTarget.scrollTop = this.messagesTarget.scrollHeight;
    }
}
