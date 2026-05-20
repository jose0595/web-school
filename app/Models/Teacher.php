<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name', 'position', 'bio', 'photo',
        'email', 'level', 'is_active', 'order'
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
