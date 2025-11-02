<?php

namespace App\Livewire;

use App\Models\Group;
use Livewire\Component;
use App\Events\GroupTyping;
use App\Models\GroupMessage;
use App\Events\GroupMessageSent;
use Illuminate\Support\Facades\Auth;

class GroupChat extends Component
{
    public $group;
    public $messages = [];
    public $newMessage = '';
    protected $listeners = ['messageReceived'];




    public function mount($groupId)
    {
        $this->group = Group::findOrFail($groupId);

        // Check if the user is part of the group
        if (!$this->group->users->contains(Auth::id())) {
            abort(403);
        }

        $this->messages = GroupMessage::where('group_id', $this->group->id)->with('sender')->get();
    }

    public function sendMessage()
    {
        
        $message = GroupMessage::create([
            'group_id' => $this->group->id,
            'sender_id' => Auth::id(),
            'message' => $this->newMessage,
        ]);

        $this->messages->push($message);

        broadcast(new GroupMessageSent($message))->toOthers();
        $this->newMessage = '';
    }

    public function typing()
    {
         broadcast(new GroupTyping($this->group->id, Auth::user()->name))->toOthers();
    }

    public function messageReceived()
    {
        $this->messages = GroupMessage::where('group_id', $this->group->id)->with('sender')->get();
    }

    public function render()
    {
        return view('livewire.group-chat')->layout('layouts.app');
    }
}

