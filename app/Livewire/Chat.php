<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Interface\Chat\ChatInterFace;
use App\Interface\Message\MessageInterFace;
use Illuminate\Support\Facades\Auth;

class Chat extends Component
{
    public int $receiverId;
    public User $receiver;
    public  $messages = [];
    public string $newMessage = '';
    protected $listeners = ['messageReceived'];

    protected MessageInterFace $messageRepository;
    protected ChatInterFace $chatRepository;

    public function boot(MessageInterFace $messageRepository, ChatInterFace $chatRepository)
    {
        $this->messageRepository = $messageRepository;
        $this->chatRepository = $chatRepository;
    }

    public function mount($receiverId)
    {
        $this->receiverId = $receiverId;
        $this->receiver = User::findOrFail($receiverId);
        $this->messageReceived();
    }

    public function sendMessage()
    {
        $message = $this->messageRepository->createMessage($this->receiverId, $this->newMessage);

        $this->messages[] = $message;

        $this->messageRepository->sentMessage($message);

        $this->newMessage = '';
    }

    public function typing()
    {
        $this->chatRepository->userTyping(Auth::id(), $this->receiverId);
    }

    public function setOnline()
    {
        $this->chatRepository->setOnline();
    }

    public function setOffline()
    {
        $this->chatRepository->setOffline();
    }

    public function messageReceived()
    {
        $this->messages = $this->messageRepository->getMessages($this->receiverId);
    }


    public function render()
    {
        return view('livewire.chat')->layout('layouts.app');
    }
}
