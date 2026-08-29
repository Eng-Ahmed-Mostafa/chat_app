<?php

namespace App\Interface\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserRepository implements UserInterFace
{
    public function getAnotherUsers()
    {
        return User::where('id','<>',Auth::id())->get();
    }

    public function getAuthGroups()
    {
        return Auth::user()->groups;
    }

    public function findUserById(int $id)
    {
        return User::findOrFail($id);
    }
}
