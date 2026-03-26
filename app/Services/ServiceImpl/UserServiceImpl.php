<?php

namespace App\Services\ServiceImpl;

use App\Models\User;
use App\Repositories\RepoImpl\UserRepoImpl;
use App\Services\Service\UserService;
use Illuminate\Support\Facades\Hash;

class UserServiceImpl implements UserService
{

    private UserRepoImpl $userRepo;

    public function __construct(UserRepoImpl $userRepo)
    {
        $this->userRepo = $userRepo;
    }


    // Get all users
    public function getAllUsers()
    {
        return $this->userRepo->getAll();
    }

    public function getUserById(int $id): User
    {
        return $this->userRepo->findById($id);
    }

    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        return $this->userRepo->create($data);
    }


    public function updateUser(int $id, array $data): User
    {
        // if (!empty($data['password'])) {
        //     $data['password'] = Hash::make($data['password']);
        // } else {
        //     unset($data['password']);
        // }
        // dd($id);
        // dd($data);
        return $this->userRepo->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->userRepo->delete($id);
    }
}
