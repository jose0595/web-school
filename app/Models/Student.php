<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'level', 'group_id', 'guardian_name', 'guardian_phone', 'address', 'birth_date', 'enrollment_date', 'status', 'notes'];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'enrollment_date' => 'date',
        ];
    }

    public function grades() { return $this->hasMany(Grade::class); }
    public function group() { return $this->belongsTo(Group::class); }
}
