<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JobApplication extends Model
{
    protected $fillable = [
        'job_posting_id', 'name', 'email', 'phone', 'message', 'cv', 'status', 'access_token', 'documents_submitted'
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'documents_submitted' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (JobApplication $app) {
            if (!$app->access_token) {
                $app->access_token = (string) Str::uuid();
            }
        });
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function documents()
    {
        return $this->hasMany(JobApplicationDocument::class);
    }
}