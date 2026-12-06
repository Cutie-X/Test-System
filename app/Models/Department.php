<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'collegename', 'description'])]
class Department extends Model
{
    use HasFactory;

    /** @return HasMany<StudentEmployee, $this> */
    public function studentEmployees(): HasMany
    {
        return $this->hasMany(StudentEmployee::class);
    }
}
