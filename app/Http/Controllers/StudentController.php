<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.index');
    }

    public function data(Request $request)
    {
        $search = $request->input('search', '');
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $totalStudents = $query->count();
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Keep the requested page within the available range.
        $page = min($page, $lastPage);

        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $studentData = $students->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'address' => $student->address,
                'date_of_birth' => $student->date_of_birth?->format('Y-m-d'),
                'age' => $student->age,
                'edit_url' => route('students.edit', $student->id),
                'delete_url' => route('students.destroy', $student->id),
            ];
        });

        return response()->json([
            'students' => $studentData,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->rules());

        Student::create($request->all());

        return redirect()->route('students.index');
    }

    public function show(Student $student)
    {
        //
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate($this->rules($student));

        $student->update($request->all());

        return redirect()->route('students.index');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required',
            'address' => 'nullable',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
