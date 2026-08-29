<div class="max-w-3xl mx-auto mt-2 p-6 bg-white rounded-2xl shadow-md h-[500px] flex flex-col justify-between">
    <h1 class="text-2xl font-bold text-center text-gray-800">{{ $receiver->name }}</h1>
    <!-- Messages Box -->
    <div id="chat-box" class="messages overflow-y-auto space-y-3 p-4 bg-gray-50 rounded-lg flex-1">
        @foreach ($messages as $msg)
            <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div>
                    <div class="max-w-xs px-4 py-2 rounded-2xl text-sm
                        {{ $msg->sender_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                        {{ $msg->message }}
                    </div>
                    <span class="block text-xs text-gray-500">
                        {{ $msg->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        @endforeach

        <!-- Typing Indicator -->
        <div id="typing-indicator" class="flex justify-start hidden">
            <div class="bg-gray-300 text-gray-700 text-sm px-3 py-1 rounded-full animate-pulse">
                {{ $receiver->name }} يكتب الآن...
            </div>
        </div>
    </div>

    <!-- Message Input -->
    <form id="message-form" wire:submit.prevent="sendMessage" class="mt-4 flex items-center gap-2">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown="typing" placeholder="اكتب رسالة..."
            class="flex-grow px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
        <input type="submit" value="إرسال"
            class="bg-red-500 text-white px-5 py-2 rounded-xl hover:bg-blue-600 transition">
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const receiverId = {{ $receiver->id }};
            const senderId = {{ auth()->id() }};
            const chatBox = document.getElementById('chat-box');
            const typingIndicator = document.getElementById('typing-indicator');

            fetch('/online', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content

                }
            });

            window.Echo.private(`chat.${senderId}.${receiverId}`).listen('SentMessage', (e) => {
                console.log(e);
                Livewire.dispatch('messageReceived');
            });

            window.Echo.private(`chat.${receiverId}.${senderId}`).listen('SentMessage', (e) => {
                console.log(e);
                Livewire.dispatch('messageReceived');
            });


            window.Echo.private(`typing.${senderId}.${receiverId}`).listen('UserTyping',(e) => {
                 typingIndicator.classList.remove('hidden');

                clearTimeout(window.typingTimeout);
                window.typingTimeout = setTimeout(() => {
                    typingIndicator.classList.add('hidden');
                }, 5000);
            });

            window.Echo.private(`typing.${receiverId}.${senderId}`).listen('UserTyping',(e) => {
                 typingIndicator.classList.remove('hidden');

                clearTimeout(window.typingTimeout);
                window.typingTimeout = setTimeout(() => {
                    typingIndicator.classList.add('hidden');
                }, 5000);
            });

            Livewire.on('messageReceived', () => {
                setTimeout(() => {
                    chatBox.scrollTop = chatBox.scrollHeight;
                }, 100); // تأخير بسيط بعد التحديث
            });


        });
    </script>
</div>
