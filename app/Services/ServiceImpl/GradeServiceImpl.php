<?php

namespace App\Services\ServiceImpl;

use App\Models\Grade;
use App\Repositories\Repo\GradeRepo;
use App\Services\Service\GradeService;

class GradeServiceImpl implements GradeService
{
    protected GradeRepo $gradeRepository;

    public function __construct(GradeRepo $gradeRepository)
    {
        $this->gradeRepository = $gradeRepository;
    }

    public function getAllGrades()
    {
        return $this->gradeRepository->getAll();
    }

    public function getActiveGrades()
    {
        return $this->gradeRepository->getActiveGrades();
    }

    public function getGradeById(int $id): Grade
    {
        return $this->gradeRepository->findById($id);
    }

    public function createGrade(array $data): Grade
    {
        return $this->gradeRepository->create($data);
    }

    public function updateGrade(Grade $grade, array $data): Grade
    {
        return $this->gradeRepository->update($grade, $data);
    }

    public function deleteGrade(Grade $grade)
    {
        return $this->gradeRepository->delete($grade);
    }
}
