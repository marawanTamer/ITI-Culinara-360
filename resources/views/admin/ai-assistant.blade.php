@extends('layouts.admin')

@section('title', 'AI Assistant')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">AI Assistant</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Ask questions about your restaurant data.</p>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-3xl min-h-[400px] flex flex-col" x-data="aiChat()">
    <div class="flex-1 overflow-y-auto mb-4 space-y-4" id="chat-container">
        <!-- Initial Message -->
        <div class="flex gap-3">
            <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined">smart_toy</span>
            </div>
            <div class="bg-surface-container rounded-2xl rounded-tl-none p-4 text-body-md text-on-surface">
                Hello! I am your restaurant management AI assistant. Ask me anything about your sales, inventory, or staff performance.
            </div>
        </div>

        <!-- Rendered Messages -->
        <template x-for="(msg, index) in messages" :key="index">
            <div>
                <!-- User Message -->
                <template x-if="msg.type === 'user'">
                    <div class="flex gap-3 flex-row-reverse mt-4">
                        <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">person</span>
                        </div>
                        <div class="bg-primary text-on-primary rounded-2xl rounded-tr-none p-4 text-body-md" x-text="msg.text"></div>
                    </div>
                </template>
                <!-- AI Message -->
                <template x-if="msg.type === 'ai'">
                    <div class="flex gap-3 mt-4">
                        <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">smart_toy</span>
                        </div>
                        <div class="bg-surface-container rounded-2xl rounded-tl-none p-4 text-body-md text-on-surface prose max-w-none" x-html="msg.text"></div>
                    </div>
                </template>
            </div>
        </template>

        <!-- Typing Indicator -->
        <template x-if="loading">
            <div class="flex gap-3 mt-4">
                <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">smart_toy</span>
                </div>
                <div class="bg-surface-container rounded-2xl rounded-tl-none p-4 text-body-md text-on-surface flex items-center gap-1.5 h-12">
                    <span class="animate-bounce inline-block w-2 h-2 bg-on-surface-variant rounded-full"></span>
                    <span class="animate-bounce inline-block w-2 h-2 bg-on-surface-variant rounded-full" style="animation-delay: 0.15s"></span>
                    <span class="animate-bounce inline-block w-2 h-2 bg-on-surface-variant rounded-full" style="animation-delay: 0.3s"></span>
                </div>
            </div>
        </template>
    </div>

    <form @submit.prevent="sendMessage" class="mt-auto border-t border-surface-container pt-4 flex gap-2">
        <input type="text" x-model="newMessage" :disabled="loading" required placeholder="Type your question..." class="flex-1 px-4 py-3 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
        <button type="submit" :disabled="loading" class="bg-primary text-on-primary px-6 rounded-lg hover:bg-inverse-surface disabled:opacity-50 transition-colors font-medium flex items-center justify-center">
            <span class="material-symbols-outlined">send</span>
        </button>
    </form>
</div>

@push('scripts')
<script>
    function aiChat() {
        return {
            newMessage: '',
            loading: false,
            messages: [],
            sendMessage() {
                if(!this.newMessage.trim()) return;
                
                let query = this.newMessage;
                this.messages.push({ type: 'user', text: query });
                this.newMessage = '';
                this.loading = true;
                this.scrollToBottom();

                fetch('{{ route('admin.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ question: query })
                })
                .then(response => response.json())
                .then(data => {
                    this.loading = false;
                    this.messages.push({ type: 'ai', text: data.answer });
                    this.scrollToBottom();
                })
                .catch(error => {
                    this.loading = false;
                    this.messages.push({ type: 'ai', text: 'Error connecting to AI service.' });
                    this.scrollToBottom();
                });
            },
            scrollToBottom() {
                setTimeout(() => {
                    const container = document.getElementById('chat-container');
                    if (container) container.scrollTop = container.scrollHeight;
                }, 100);
            }
        }
    }
</script>
@endpush
@endsection
