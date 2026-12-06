<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('studentEmployee.department');
        $dashboardStats = null;

        if ($user->can('manage-users')) {
            $dashboardStats = [
                'users' => User::query()->count(),
                'activeUsers' => User::query()->where('status', User::STATUS_ACTIVE)->count(),
                'students' => User::query()->where('role', 'Student')->count(),
                'employees' => User::query()->where('role', 'Employee')->count(),
                'departments' => Department::query()->count(),
            ];
        }

        return view('admin.dashboard', [
            'user' => $user,
            'dashboardStats' => $dashboardStats,
        ]);
    }
}
