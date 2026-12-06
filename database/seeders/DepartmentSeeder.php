<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['code' => 'CCS', 'collegename' => 'College of Computer Studies', 'description' => 'Computer and information technology programs.'],
            ['code' => 'COE', 'collegename' => 'College of Engineering', 'description' => 'Engineering programs and laboratories.'],
            ['code' => 'CBA', 'collegename' => 'College of Business Administration', 'description' => 'Business, management, and entrepreneurship programs.'],
        ] as $department) {
            Department::updateOrCreate(['code' => $department['code']], $department);
        }
    }
}
