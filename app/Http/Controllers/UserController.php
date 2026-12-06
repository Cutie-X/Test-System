<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\StudentEmployee;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', Rule::in(User::ROLES)],
            'status' => ['nullable', Rule::in(array_keys(User::STATUSES))],
        ]);
        $status = (int) ($filters['status'] ?? User::STATUS_ACTIVE);

        $users = User::query()
            ->with('studentEmployee.department')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('middlename', 'like', "%{$search}%")
                        ->orWhere('lastname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, fn ($query, string $role) => $query->where('role', $role))
            ->where('status', $status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.user-management', [
            'users' => $users,
            'roles' => User::ROLES,
            'statuses' => User::STATUSES,
            'departments' => Department::query()->orderBy('collegename')->get(),
            'filters' => $filters,
            'status' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        DB::transaction(function () use ($validated): void {
            $user = User::create($validated['user']);
            $profile = $validated['profile'];

            if ($profile !== null && $validated['user']['role'] === 'Employee') {
                $profile['employee_id'] = $this->generateEmployeeId();
            }

            $this->syncProfile($user, $profile);
        });

        return to_route('users.index')->with('success', 'User account created successfully.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        DB::transaction(function () use ($user, $validated): void {
            $user->update($validated['user']);
            $this->syncProfile($user, $validated['profile']);
        });

        return to_route('users.index')->with('success', 'User account updated successfully.');
    }

    /** @return array{user: array<string, mixed>, profile: array<string, mixed>|null} */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $profile = $user?->studentEmployee;
        $requiresProfile = in_array($request->input('role'), ['Student', 'Employee'], true);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(User::ROLES)],
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
            'password' => [$user === null ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'lastname' => [Rule::requiredIf($requiresProfile), 'nullable', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'department_id' => [Rule::requiredIf($requiresProfile), 'nullable', 'integer', Rule::exists('departments', 'id')],
        ];

        if ($user !== null) {
            $rules['employee_id'] = [
                Rule::requiredIf($request->input('role') === 'Employee'),
                'nullable',
                'string',
                'max:255',
                Rule::unique('student_employees', 'employee_id')->ignore($profile),
            ];
        }

        $validated = $request->validate($rules);

        $userData = collect($validated)->only(['name', 'email', 'role', 'status', 'password'])->all();

        if ($requiresProfile) {
            $userData['lastname'] = $validated['lastname'];
            $userData['middlename'] = $validated['middlename'] ?? null;
        }

        if (blank($userData['password'] ?? null)) {
            unset($userData['password']);
        }

        return [
            'user' => $userData,
            'profile' => $requiresProfile ? [
                'employee_id' => $validated['employee_id'] ?? null,
                'department_id' => $validated['department_id'],
            ] : null,
        ];
    }

    private function generateEmployeeId(): string
    {
        $lastEmployeeNumber = StudentEmployee::query()
            ->whereNotNull('employee_id')
            ->pluck('employee_id')
            ->reduce(function (int $currentNumber, string $employeeId): int {
                if (preg_match('/\AEMP-(\d+)\z/i', $employeeId, $matches) !== 1) {
                    return $currentNumber;
                }

                return max($currentNumber, (int) $matches[1]);
            }, 1000);

        do {
            $lastEmployeeNumber++;
            $employeeId = sprintf('EMP-%04d', $lastEmployeeNumber);
        } while (StudentEmployee::query()->where('employee_id', $employeeId)->exists());

        return $employeeId;
    }

    /** @param array<string, mixed>|null $profile */
    private function syncProfile(User $user, ?array $profile): void
    {
        if ($profile === null) {
            $user->studentEmployee()->delete();

            return;
        }

        $user->studentEmployee()->updateOrCreate([], $profile);
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->update(['status' => User::STATUS_INACTIVE]);

        return to_route('users.index', ['status' => User::STATUS_INACTIVE])
            ->with('success', 'User account deactivated successfully.');
    }

    public function activate(User $user): RedirectResponse
    {
        if ($user->status === User::STATUS_ACTIVE) {
            return to_route('users.index', ['status' => User::STATUS_ACTIVE])
                ->with('success', 'User account is already active.');
        }

        $user->update(['status' => User::STATUS_ACTIVE]);

        return to_route('users.index', ['status' => User::STATUS_ACTIVE])
            ->with('success', 'User account reactivated successfully.');
    }
}
