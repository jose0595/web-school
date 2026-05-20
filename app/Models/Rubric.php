<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Rubric extends Model
{
    protected $fillable = ['name', 'description', 'criteria', 'subject', 'level', 'is_active'];

    protected function casts(): array
    {
        return [
            'criteria' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
