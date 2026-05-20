<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Admission extends Model
{
    protected $fillable = [
        'parent_name',
        'parent_email',
        'parent_phone',
        'student_name',
        'student_age',
        'level',
        'message',
        'status',
        'access_token',
        'documents_submitted',
    ];

    protected function casts(): array
    {
        return [
            'student_age' => 'integer',
            'documents_submitted' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Admission $admission) {
            if (!$admission->access_token) {
                $admission->access_token = (string) Str::uuid();
            }
        });
    }

    public function documents()
    {
        return $this->hasMany(AdmissionDocument::class);
    }
}