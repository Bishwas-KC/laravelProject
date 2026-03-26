<?php

namespace App\Http\Controllers;

use App\Services\Service\GradeService;
use Illuminate\Http\Request;

class GradeController extends Controller
{
   protected GradeService $gradeService;

    public function __construct(GradeService $gradeService)
    {
        $this->gradeService = $gradeService;
    }

    // LIST all grades
    public function index()
    {
        try {
            $grades = $this->gradeService->getAllGrades();
            return view('grades.index', compact('grades'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // SHOW create form
    public function create()
    {
        return view('grades.create');
    }

    // SAVE new grade
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:100',
                'section'     => 'nullable|string|max:10',
                'description' => 'nullable|string',
                'capacity'    => 'required|integer|min:1|max:500',
                'status'      => 'required|in:active,inactive',
            ]);

            $this->gradeService->createGrade($request->all());

            return redirect()->route('grades.index')
                             ->with('success', 'Grade created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    // SHOW single grade
    public function show($id)
    {
        try {
            $grade = $this->gradeService->getGradeById($id);
            return view('grades.show', compact('grade'));
        } catch (\Exception $e) {
            return redirect()->route('grades.index')->with('error', $e->getMessage());
        }
    }

    // SHOW edit form
    public function edit($id)
    {
        try {
            $grade = $this->gradeService->getGradeById($id);
            return view('grades.edit', compact('grade'));
        } catch (\Exception $e) {
            return redirect()->route('grades.index')->with('error', $e->getMessage());
        }
    }

    // UPDATE grade
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:100',
                'section'     => 'nullable|string|max:10',
                'description' => 'nullable|string',
                'capacity'    => 'required|integer|min:1|max:500',
                'status'      => 'required|in:active,inactive',
            ]);

            $grade = $this->gradeService->getGradeById($id);
            $this->gradeService->updateGrade($grade, $request->all());

            return redirect()->route('grades.index')
                             ->with('success', 'Grade updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // DELETE grade
    public function destroy($id)
    {
        try {
            $grade = $this->gradeService->getGradeById($id);
            $this->gradeService->deleteGrade($grade);

            return redirect()->route('grades.index')
                             ->with('success', 'Grade deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('grades.index')->with('error', $e->getMessage());
        }
    }
}
