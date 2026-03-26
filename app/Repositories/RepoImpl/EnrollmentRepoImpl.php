<?php

namespace App\Repositories\RepoImpl;

use App\Models\Enrollment;
use App\Repositories\Repo\EnrollmentRepo;

class EnrollmentRepoImpl implements EnrollmentRepo
{
    protected Enrollment $model;

    public function __construct(Enrollment $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with(['user', 'grade'])->get();
    }

    public function findById(int $id): Enrollment
    {
        $enrollment = $this->model->with(['user', 'grade'])->find($id);
        if (!$enrollment) throw new \Exception("Enrollment not found.");
        return $enrollment;
    }

    public function getByUser(int $userId)
    {
        return $this->model->with('grade')
                           ->where('user_id', $userId)->get();
    }

    public function getByGrade(int $gradeId)
    {
        return $this->model->with('user')
                           ->where('grade_id', $gradeId)->get();
    }

    public function enroll(array $data): Enrollment
    {
        return $this->model->create($data);
    }

    public function update(Enrollment $enrollment, array $data): Enrollment
    {
        $enrollment->update($data);
        return $enrollment;
    }

    public function unenroll(Enrollment $enrollment): bool
    {
        return $enrollment->delete();
    }

    public function isAlreadyEnrolled(int $userId, int $gradeId): bool
    {
        return $this->model->where('user_id', $userId)
                           ->where('grade_id', $gradeId)
                           ->where('status', 'active')
                           ->exists();
    }

    // Check if user already has an active enrollment in ANY grade
    public function hasActiveEnrollment(int $userId): bool
    {
        return $this->model
                    ->where('user_id', $userId)
                    ->where('status', 'active')
                    ->exists();
    }

    // Get the current active enrollment of user
    public function getActiveEnrollment(int $userId): ?Enrollment
    {
        return $this->model
                    ->with('grade')
                    ->where('user_id', $userId)
                    ->where('status', 'active')
                    ->first();
    }
}
