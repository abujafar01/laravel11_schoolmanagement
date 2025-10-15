<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRecord extends Model
{
    protected $table = 'student_records'; // টেবিল নাম

    protected $fillable = [
        'student_id',
        'subject',
        'marks',
        // অন্যান্য ফিল্ড
    ];
}

