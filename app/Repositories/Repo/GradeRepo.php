<?php

namespace App\Repositories\Repo;
use App\Models\Grade;

interface GradeRepo
{
    
    public function getAll();
    public function findById(int $id): Grade;
    public function create(array $data): Grade;
    public function update(Grade $grade, array $data): Grade;
    public function delete(Grade $grade): bool;
    public function getActiveGrades();
}
