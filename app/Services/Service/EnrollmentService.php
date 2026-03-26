<?php

namespace App\Services\Service;

interface EnrollmentService
{
    public function getAllEnrollments();
    public function getEnrollmentById(int $id);
    public function enrollUser(int $userId, int $gradeId, array $data);
    public function updateEnrollment(int $id, array $data);
    public function unenrollUser(int $id): bool;
    public function getUserEnrollments(int $userId);
    public function getGradeEnrollments(int $gradeId);
    public function getActiveEnrollment(int $userId);
}
