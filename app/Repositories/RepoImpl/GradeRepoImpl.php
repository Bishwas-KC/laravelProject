<?php

namespace App\Repositories\RepoImpl;

use App\Models\Grade;
use App\Repositories\Repo\GradeRepo;

class GradeRepoImpl implements GradeRepo
{
     protected Grade $model;

    public function __construct(Grade $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function findById(int $id): Grade
    {
        $grade = $this->model->find($id);
        if (!$grade) throw new \Exception("Grade not found.");
        return $grade;
    }

    public function create(array $data): Grade
    {
        return $this->model->create($data);
    }

    public function update(Grade $grade, array $data): Grade
    {
        $grade->update($data);
        return $grade;
    }

    public function delete(Grade $grade): bool
    {
        return $grade->delete();
    }

    public function getActiveGrades()
    {
        return $this->model->where('status', 'active')->get();
    }
}
