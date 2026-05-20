<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    protected $fillable = [
        'title', 'description', 'requirements',
        'location', 'type', 'closing_date', 'is_active'
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'closing_date' => 'date',
        ];
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
