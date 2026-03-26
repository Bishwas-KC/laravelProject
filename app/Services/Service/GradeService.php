<?php

namespace App\Services\Service;

use App\Models\Grade;

interface GradeService
{
    public function getAllGrades();
    public function getActiveGrades();
    public function getGradeById(int $id): Grade;
    public function createGrade(array $data): Grade;
    public function updateGrade(Grade $grade, array $data): Grade;
    public function deleteGrade(Grade $grade);
}
