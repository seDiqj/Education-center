<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'father_name',
        'phone',
        'email',
        'address',
        'gender',
        'dob',
        'tazkira',
        'status'
    ];

    // ارتباط با کلاس‌ها (Many-to-Many)
    public function classes()
    {
        return $this->belongsToMany(ClassRoom::class, 'class_student');
    }

    // ارتباط با پرداخت‌ها (One-to-Many)
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
