<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::with('program')->orderBy('title')->paginate(20);

        return view('admin.courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('admin.courses.form', [
            'course' => new Course(['level' => 'Dasar', 'cefr' => 'A1']),
            'programs' => Program::orderBy('name')->get(),
            'action' => route('admin.courses.store'),
            'method' => 'POST',
            'heading' => 'Tambah Kursus',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Course::create($this->validated($request));

        return redirect()->route('admin.courses.index')->with('status', 'Kursus ditambahkan.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', [
            'course' => $course,
            'programs' => Program::orderBy('name')->get(),
            'action' => route('admin.courses.update', $course),
            'method' => 'PUT',
            'heading' => 'Ubah Kursus',
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request));

        return redirect()->route('admin.courses.index')->with('status', 'Kursus diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'Kursus dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'title' => ['required', 'string', 'max:120'],
            'tutor' => ['required', 'string', 'max:80'],
            'level' => ['required', Rule::in(['Dasar', 'Menengah', 'Lanjutan'])],
            'cefr' => ['required', Rule::in(['A1', 'A2', 'B1', 'B2', 'C1', 'C2'])],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
