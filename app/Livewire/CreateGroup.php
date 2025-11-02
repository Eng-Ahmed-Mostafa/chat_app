<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Group;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreateGroup extends Component
{
    public $groupName;
    public $selectedUsers = [];

    public function save()
    {
        $this->validate([
            'groupName' => 'required|string|max:255',
            'selectedUsers' => 'required|array|min:1',
        ]);

        // دمج المستخدم الحالي مع الأعضاء المحددين
        // $userIds = collect($this->selectedUsers)->merge([Auth::id()])->unique()->toArray();
        $userIds = collect($this->selectedUsers)->merge([Auth::id()])->unique()->toArray();


        $group = Group::create(['name' => $this->groupName]);
        $group->users()->attach($userIds);

        session()->flash('success', 'تم إنشاء المجموعة بنجاح!');
        $this->reset(['groupName', 'selectedUsers']);
    }



    public function render()
    {
        $users = User::where('id','<>',Auth::id())->orderBy('name')->get();
        return view('livewire.create-group',compact('users'))->layout('layouts.app');
    }
}
