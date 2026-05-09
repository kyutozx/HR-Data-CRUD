<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    use HasUuid;

    protected $fillable = [
        'nik',
        'full_name',
        'dept_id',
        'designation',
        'gender',
        'birth_place',
        'birth_date',
        'phone_no',
        'join_date',
        'join_end',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'join_date' => 'date',
        'join_end' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
