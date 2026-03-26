<?php

namespace App\Services\ServiceImpl;

use App\Repositories\Repo\EnrollmentRepo;
use App\Repositories\Repo\GradeRepo;
use App\Repositories\Repo\UserRepo;
use App\Services\Service\EnrollmentService;

class EnrollmentServiceImpl implements EnrollmentService
{
    protected EnrollmentRepo $enrollmentRepository;
    protected GradeRepo $gradeRepository;
    protected UserRepo $userRepository;

    public function __construct(
        EnrollmentRepo $enrollmentRepository,
        GradeRepo      $gradeRepository,
        UserRepo       $userRepository
    ) {
        $this->enrollmentRepository = $enrollmentRepository;
        $this->gradeRepository      = $gradeRepository;
        $this->userRepository       = $userRepository;
    }

    public function getAllEnrollments()
    {
        return $this->enrollmentRepository->getAll();
    }

    public function getEnrollmentById(int $id)
    {
        return $this->enrollmentRepository->findById($id);
    }

    public function enrollUser(int $userId, int $gradeId, array $data)
    {
        // Step 1 — Check user exists
        $this->userRepository->findById($userId);

        // Step 2 — Check grade exists and is active
        $grade = $this->gradeRepository->findById($gradeId);

        if ($grade->status !== 'active') {
            throw new \Exception("Cannot enroll in an inactive grade.");
        }

        // Step 3 — MAIN FIX: Check if student already enrolled in ANY grade
        if ($this->enrollmentRepository->hasActiveEnrollment($userId)) {

            // Get which grade they are currently in
            $current = $this->enrollmentRepository->getActiveEnrollment($userId);

            throw new \Exception(
                "Student is already enrolled in '{$current->grade->name}'. 
                 Please unenroll them first before enrolling in a new grade."
            );
        }

        // Step 4 — Check grade capacity
        if ($grade->enrolledCount() >= $grade->capacity) {
            throw new \Exception(
                "Grade '{$grade->name}' is full ({$grade->capacity} students). 
                 Cannot enroll more students."
            );
        }

        // Step 5 — Enroll the student
        return $this->enrollmentRepository->enroll([
            'user_id'       => $userId,
            'grade_id'      => $gradeId,
            'enrolled_date' => $data['enrolled_date'] ?? now()->toDateString(),
            'status'        => 'active',
            'notes'         => $data['notes'] ?? null,
        ]);
    }

    public function updateEnrollment(int $id, array $data)
    {
        $enrollment = $this->enrollmentRepository->findById($id);
        return $this->enrollmentRepository->update($enrollment, $data);
    }

    public function unenrollUser(int $id): bool
    {
        $enrollment = $this->enrollmentRepository->findById($id);
        return $this->enrollmentRepository->unenroll($enrollment);
    }

    public function getUserEnrollments(int $userId)
    {
        return $this->enrollmentRepository->getByUser($userId);
    }

    public function getGradeEnrollments(int $gradeId)
    {
        return $this->enrollmentRepository->getByGrade($gradeId);
    }

    public function getActiveEnrollment(int $userId)
    {
        return $this->enrollmentRepository->getActiveEnrollment($userId);
    }
}
