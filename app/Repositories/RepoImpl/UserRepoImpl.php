<?php

namespace App\Repositories\RepoImpl;

use App\Models\User;
use App\Repositories\Repo\UserRepo;
use App\Exceptions\UserNotFoundException; 

class UserRepoImpl implements UserRepo
{
    protected User $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function findById(int $id): User
    {
        $user = $this->model->find($id);

        if (!$user) {
            throw new UserNotFoundException("User with ID $id not found.");
        }
        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): User
    {
        $model = $this->findById($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id) : bool
    {
        return $model = $this->findById($id)->delete();
    }
}