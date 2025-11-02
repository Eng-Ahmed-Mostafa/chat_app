<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Message;
use Livewire\Component;
use App\Events\UserTyping;
use App\Events\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class Chat extends Component
{
    public $receiverId;
    public $receiver;
    public $messages = [];
    public $newMessage = '';
    protected $listeners = ['messageReceived'];


    public function mount($receiverId)
    {
        $this->receiverId = $receiverId;
        $this->receiver = User::findOrFail($receiverId);
        $this->loadMessages();
    }

    public function sendMessage()
    {
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->receiver->id,
            'message' => $this->newMessage,
        ]);

        $this->messages->push($message);
        
        broadcast(new SentMessage($message))->toOthers();

        $this->newMessage = ''; 
    }

    public function typing()
    {
        broadcast(new UserTyping(Auth::id(), $this->receiver->id))->toOthers();
    }

    public function setOnline()
    {
        Cache::put('user-is-online-' . Auth::id(), true, now()->addMinutes(5));
    }

    public function setOffline()
    {
        Cache::forget('user-is-online-' . Auth::id());
    }

    public function messageReceived()
    {
        $this->loadMessages();
    }


    protected function loadMessages()
    {
        $this->messages = Message::where(function($query) {
            $query->where('receiver_id', Auth::id())->where('sender_id', $this->receiverId);
        })->orWhere(function($query) {
            $query->where('receiver_id', $this->receiverId)->where('sender_id', Auth::id());
        })->orderBy('created_at')->get();
    }

    public function render()
    {
        return view('livewire.chat')->layout('layouts.app');
    }
}
