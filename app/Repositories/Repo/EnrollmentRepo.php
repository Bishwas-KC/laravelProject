<?php

namespace App\Repositories\Repo;

use App\Models\Enrollment;

interface EnrollmentRepo
{
    public function getAll();
    public function findById(int $id): Enrollment;
    public function getByUser(int $userId);
    public function getByGrade(int $gradeId);
    public function enroll(array $data): Enrollment;
    public function update(Enrollment $enrollment, array $data): Enrollment;
    public function unenroll(Enrollment $enrollment): bool;
    public function isAlreadyEnrolled(int $userId, int $gradeId): bool;
    //Check if user has ANY active enrollment
    public function hasActiveEnrollment(int $userId): bool;
    // Get current active enrollment of user
    public function getActiveEnrollment(int $userId): ?Enrollment;
}
