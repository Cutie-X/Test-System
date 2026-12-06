<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        return view('admin.departments', [
            'departments' => Department::query()->withCount('studentEmployees')->orderBy('collegename')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($this->validateDepartment($request));

        return to_route('departments.index')->with('success', 'Department created successfully.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validateDepartment($request, $department));

        return to_route('departments.index')->with('success', 'Department updated successfully.');
    }

    /** @return array<string, string|null> */
    private function validateDepartment(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('departments', 'code')->ignore($department)],
            'collegename' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
