<?php

namespace App\Interface\User;

interface UserInterFace
{
    public function getAnotherUsers();
    public function getAuthGroups();

    public function findUserById(int $id);
}
