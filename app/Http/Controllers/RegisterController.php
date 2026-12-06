<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function index(): View
    {
        return view('authentication.register', [
            'departments' => Department::query()->orderBy('collegename')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'department_id' => ['required', 'integer', Rule::exists('departments', 'id')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'lastname' => $validated['lastname'],
                'middlename' => $validated['middlename'] ?? null,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'Student',
                'status' => User::STATUS_ACTIVE,
            ]);

            $user->studentEmployee()->create([
                'department_id' => $validated['department_id'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return to_route('dashboard')->with('success', 'Account created successfully.');
    }
}
