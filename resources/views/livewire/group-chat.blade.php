<div class="max-w-3xl mx-auto mt-2 p-6 bg-white rounded-2xl shadow-md h-[500px] flex flex-col justify-between">
    <h1 class="text-2xl font-bold text-center text-gray-800">{{ $group->name }}</h1>
    <!-- Messages Box -->
    <div id="chat-box" class="messages overflow-y-auto space-y-3 p-4 bg-gray-50 rounded-lg flex-1">
        @foreach ($messages as $msg)
            <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs">

                    <!-- Name -->
                    <div class="text-xs text-gray-500 mb-1 px-2">
                        {{ $msg->sender->name }}
                    </div>

                    <!-- Message -->
                    <div
                        class="px-3 py-2 rounded-2xl shadow-sm
            {{ $msg->sender_id === auth()->id()
                ? 'bg-blue-500 text-white rounded-br-md'
                : 'bg-gray-200 text-gray-800 rounded-bl-md' }}">

                        <!-- Message -->
                        <div class="text-sm leading-relaxed break-words">
                            {{ $msg->message }}
                        </div>

                        <!-- Time -->
                        <div
                            class="text-[10px] text-right mt-1
                {{ $msg->sender_id === auth()->id() ? 'text-blue-100' : 'text-gray-500' }}">
                            {{ $msg->created_at->diffForHumans() }}
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

        <!-- Typing Indicator -->
        <div id="typing-indicator" class="flex justify-start hidden">
            <div id="innerTypingIndicator"
                class="bg-gray-300 text-gray-700 text-sm px-3 py-1 rounded-full animate-pulse">

            </div>
        </div>
    </div>

    <!-- Message Input -->
    <form id="message-form" wire:submit.prevent="sendMessage" class="mt-4 flex items-center gap-2">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown="typing"
            placeholder="اكتب رسالة..."
            class="flex-grow px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
        <input type="submit" value="إرسال"
            class="bg-red-500 text-white px-5 py-2 rounded-xl hover:bg-blue-600 transition">
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const groupId = {{ $group->id }};
            const chatBox = document.getElementById('chat-box');
            const typingIndicator = document.getElementById('typing-indicator');
            const innerTypingIndicator = document.getElementById('innerTypingIndicator');

            console.log(groupId);
            window.Echo.private(`group.${groupId}`).listen('GroupMessageSent', (e) => {
                console.log(e);
                Livewire.dispatch('messageReceived');
            });



            window.Echo.private(`group.typing.${groupId}`)
                .listen('GroupTyping', (e) => {
                    if (e.userName !== "{{ auth()->user()->name }}") {
                        innerTypingIndicator.innerText = `${e.userName} يكتب الآن...`;
                        typingIndicator.classList.remove('hidden');

                        clearTimeout(window.typingTimeout);
                        window.typingTimeout = setTimeout(() => {
                            typingIndicator.classList.add('hidden');
                            innerTypingIndicator.innerText = '';
                        }, 5000);
                    }

                });

            Livewire.on('messageReceived', () => {
                setTimeout(() => {
                    chatBox.scrollTop = chatBox.scrollHeight;
                }, 100);
            });


        });
    </script>
</div>
