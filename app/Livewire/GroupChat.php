<?php

namespace App\Livewire;

use App\Models\Group;
use Livewire\Component;
use App\Interface\Group\GroupInterFace;
use App\Interface\Message\MessageInterFace;
use App\Models\GroupMessage;
use Illuminate\Support\Facades\Auth;

class GroupChat extends Component
{
    public Group $group;
    public $messages = [];
    public string $newMessage = '';
    protected $listeners = ['messageReceived'];
    protected GroupInterFace $groupRepository;
    protected MessageInterFace $messageRepository;

    public function boot(GroupInterFace $groupRepository, MessageInterFace $messageRepository)
    {
        $this->groupRepository = $groupRepository;
        $this->messageRepository = $messageRepository;
    }

    public function mount($groupId)
    {
        $this->group = $this->groupRepository->getGroupById($groupId);

        // Check if the user is part of the group
        if (!$this->group->users->contains(Auth::id())) {
            abort(403);
        }

        $this->messages = $this->messageRepository->getGroupMessages($this->group->id);
    }

    public function sendMessage()
    {

        $message = $this->messageRepository->createGroupMessage($this->group->id, $this->newMessage);

        $this->messages[] = $message;

        $this->messageRepository->sentGroupMessage($message);
        $this->newMessage = '';
    }

    public function typing()
    {
        $this->groupRepository->groupTyping($this->group->id);
    }

    public function messageReceived()
    {
        $this->messages = $this->messageRepository->getGroupMessages($this->group->id);
    }

    public function render()
    {
        return view('livewire.group-chat')->layout('layouts.app');
    }
}

