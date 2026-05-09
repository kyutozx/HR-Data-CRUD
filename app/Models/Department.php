<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    use HasUuid;

    protected $fillable = [
        'dept_name',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'dept_id');
    }
}
