<?php

namespace App\Services\Service;

use App\Models\User;

interface UserService
{

    public function getAllUsers();
    public function getUserById(int $id);   
    public function createUser(array $data);
    public function updateUser(int $id, array $data);
    public function deleteUser(int $id);
}
