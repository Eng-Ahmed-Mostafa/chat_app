<?php

namespace App\Interface\Message;

use App\Models\GroupMessage;
use App\Models\Message;

interface MessageInterFace
{
    public function getMessages(int $receiverId);
    public function createMessage(int $receiverId, string $message);
    public function sentMessage(Message $message);

    // Group message methods
    public function getGroupMessages(int $groupId);
    public function createGroupMessage(int $groupId, string $message);
    public function sentGroupMessage(GroupMessage $message);
}
