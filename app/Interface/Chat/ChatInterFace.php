<?php

namespace App\Interface\Chat;

interface ChatInterFace
{
    public function userTyping(int $senderId, int $receiverId);
    public function setOnline();
    public function setOffline();
}
