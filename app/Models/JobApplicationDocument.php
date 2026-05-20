<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplicationDocument extends Model
{
    protected $fillable = [
        'job_application_id', 'name', 'file_path'
    ];

    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }
}