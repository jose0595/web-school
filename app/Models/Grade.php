<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['student_id', 'subject', 'grade', 'period', 'academic_year', 'teacher_id', 'group_id', 'notes'];

    protected function casts(): array
    {
        return ['grade' => 'decimal:2'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function group() { return $this->belongsTo(Group::class); }
}
