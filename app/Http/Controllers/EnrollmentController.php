<?php

namespace App\Http\Controllers;

use App\Services\Service\EnrollmentService;
use App\Services\Service\GradeService;
use App\Services\Service\UserService;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    protected EnrollmentService $enrollmentService;
    protected GradeService $gradeService;
    protected UserService $userService;

    public function __construct(
        EnrollmentService $enrollmentService,
        GradeService      $gradeService,
        UserService       $userService
    ) {
        $this->enrollmentService = $enrollmentService;
        $this->gradeService      = $gradeService;
        $this->userService       = $userService;
    }

    // List all enrollments
    public function index()
    {
        $enrollments = $this->enrollmentService->getAllEnrollments();
        return view('enrollments.index', compact('enrollments'));
    }

    // Show enroll form
    public function create()
    {
        // Load users with their active enrollments
        $users  = $this->userService->getAllUsers()->load('enrollments.grade');
        $grades = $this->gradeService->getActiveGrades();
        return view('enrollments.create', compact('users', 'grades'));
    }
    // public function create()
    // {
    //     $users  = $this->userService->getAllUsers();
    //     $grades = $this->gradeService->getActiveGrades();
    //     return view('enrollments.create', compact('users', 'grades'));
    // }

    // Save enrollment
    public function store(Request $request)
    {
        //dd($request->all());
        try {
            $request->validate([
                'user_id'       => 'required|exists:user_table_Description,id',
                'grade_id'      => 'required|exists:grades,id',
                'enrolled_date' => 'required|date',
                'notes'         => 'nullable|string',
            ]);

            $this->enrollmentService->enrollUser(
                $request->user_id,
                $request->grade_id,
                $request->all()
            );

            return redirect()->route('enrollments.index')
                ->with('success', 'User enrolled successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    // Show enrollments of a specific user
    public function showUserEnrollments($userId)
    {
        $user        = $this->userService->getUserById($userId);
        $enrollments = $this->enrollmentService->getUserEnrollments($userId);
        return view('enrollments.user', compact('user', 'enrollments'));
    }

    // Show students in a specific grade
    public function showGradeEnrollments($gradeId)
    {
        $grade       = $this->gradeService->getGradeById($gradeId);
        $enrollments = $this->enrollmentService->getGradeEnrollments($gradeId);
        return view('enrollments.grade', compact('grade', 'enrollments'));
    }

    // Remove enrollment
    public function destroy($id)
    {
        try {
            $this->enrollmentService->unenrollUser($id);
            return redirect()->route('enrollments.index')
                ->with('success', 'User unenrolled successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
