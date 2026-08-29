<?php

namespace App\Interface\Chat;

use App\Events\UserTyping;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChatRepository implements ChatInterFace
{
    public function userTyping(int $senderId, int $receiverId)
    {
        broadcast(new UserTyping($senderId, $receiverId))->toOthers();
    }

    public function setOnline()
    {
        Cache::put('user-is-online-' . Auth::id(), true, now()->addMinutes(5));

    }

    public function setOffline()
    {
        Cache::forget('user-is-online-' . Auth::id());
    }
}
