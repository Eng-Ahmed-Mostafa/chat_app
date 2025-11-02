<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Group;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Users extends Component
{
    public function render()
    {
        $groups = Auth::user()->groups;
        $users = User::where('id','<>',Auth::id())->get();
        return view('livewire.users',compact('users','groups'))->layout('layouts.app');
    }
}
