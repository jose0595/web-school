<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\JobPosting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@escuela.edu.mx',
            'password' => bcrypt('password'),
        ]);

        Teacher::create([
            'name' => 'María García López',
            'position' => 'Directora General',
            'bio' => 'Más de 20 años de experiencia en educación. Apasionada por la formación integral de los estudiantes y la innovación pedagógica.',
            'email' => 'maria.garcia@escuela.edu.mx',
            'level' => 'Ambos',
            'order' => 1,
        ]);

        Teacher::create([
            'name' => 'Juan Carlos Méndez',
            'position' => 'Coordinador Académico',
            'bio' => 'Especialista en pedagogía infantil con maestría en innovación educativa.',
            'email' => 'juan.mendez@escuela.edu.mx',
            'level' => 'Primaria',
            'order' => 2,
        ]);

        Teacher::create([
            'name' => 'Ana Laura Torres',
            'position' => 'Maestra de Kinder',
            'bio' => 'Educadora certificada con enfoque Montessori y amplia experiencia en estimulación temprana.',
            'email' => 'ana.torres@escuela.edu.mx',
            'level' => 'Kinder',
            'order' => 3,
        ]);

        Teacher::create([
            'name' => 'Pedro Hernández Ruiz',
            'position' => 'Maestro de Matemáticas',
            'bio' => 'Ingeniero de profesión, maestro por vocación. Creador del método lúdico para matemáticas.',
            'email' => 'pedro.hernandez@escuela.edu.mx',
            'level' => 'Primaria',
            'order' => 4,
        ]);

        JobPosting::create([
            'title' => 'Maestro de Inglés - Primaria',
            'description' => 'Buscamos un maestro de inglés apasionado para impartir clases en nivel primaria. El candidato ideal debe tener experiencia en enseñanza de inglés como segunda lengua y capacidad para crear ambientes de aprendizaje dinámicos y participativos.',
            'requirements' => '• Título en enseñanza de inglés o afín\n• Certificación C1 de inglés mínimo\n• Experiencia mínima de 2 años con niños\n• Conocimiento de metodologías activas',
            'location' => 'Ciudad',
            'type' => 'Tiempo completo',
            'closing_date' => now()->addDays(30),
        ]);

        JobPosting::create([
            'title' => 'Asistente Educativo - Kinder',
            'description' => 'Apoyo en el aula de kinder para actividades pedagógicas y cuidado de los niños.',
            'requirements' => '• Estudios en educación infantil\n• Experiencia con niños de 3-5 años\n• Primeros auxilios básicos',
            'location' => 'Ciudad',
            'type' => 'Tiempo completo',
            'closing_date' => now()->addDays(45),
        ]);
    }
}
