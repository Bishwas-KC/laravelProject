<?php

namespace App\Repositories\Repo;
use App\Models\User;

interface UserRepo
{
    public function getAll();
    public function findById(int $id): User;
    public function findByEmail(string $email): ?User;
    public function create(array $data): User;        
    public function update(int $id, array $data): User;
    public function delete(int $id) : bool;
}


