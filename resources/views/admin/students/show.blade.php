@extends('layouts.admin')

@section('title', $student->name)

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.students.index') }}" class="inline-flex items-center gap-2 text-school-gray hover:text-school-blue transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a alumnos
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-lg transition-all duration-300 mb-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white text-2xl font-bold shadow-sm">
                    {{ substr($student->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-school-navy">{{ $student->name }}</h2>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="px-3 py-1 bg-school-light-blue/10 text-school-light-blue text-xs rounded-full font-medium">{{ $student->level }}</span>
                        @if ($student->status === 'active')
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-school-green rounded-full"></span>
                            Activo
                        </span>
                        @elseif ($student->status === 'inactive')
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-500 text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                            Inactivo
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-blue/10 text-school-blue text-xs rounded-full font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Graduado
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.students.edit', $student) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Editar
                </a>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8 pt-6 border-t border-gray-100">
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Email</p>
                <p class="text-school-navy font-medium">{{ $student->email ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Teléfono</p>
                <p class="text-school-navy font-medium">{{ $student->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Grupo</p>
                <p class="text-school-navy font-medium">{{ $student->group->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Fecha de Nacimiento</p>
                <p class="text-school-navy font-medium">{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Inscripción</p>
                <p class="text-school-navy font-medium">{{ $student->enrollment_date ? $student->enrollment_date->format('d/m/Y') : '—' }}</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 mt-6">
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Tutor</p>
                <p class="text-school-navy font-medium">{{ $student->guardian_name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Teléfono del Tutor</p>
                <p class="text-school-navy font-medium">{{ $student->guardian_phone ?? '—' }}</p>
            </div>
        </div>

        @if ($student->address)
        <div class="mt-6">
            <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Dirección</p>
            <p class="text-school-navy">{{ $student->address }}</p>
        </div>
        @endif

        @if ($student->notes)
        <div class="mt-6">
            <p class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-1">Notas</p>
            <p class="text-school-gray">{{ $student->notes }}</p>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-school-navy">Calificaciones</h3>
            <a href="{{ route('admin.grades.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Agregar Calificación
            </a>
        </div>
        @if ($student->grades->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Materia</th>
                        <th class="px-6 py-3 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Calificación</th>
                        <th class="px-6 py-3 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Periodo</th>
                        <th class="px-6 py-3 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Año</th>
                        <th class="px-6 py-3 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Maestro</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($student->grades as $grade)
                    <tr class="hover:bg-school-light/50 transition-all duration-200">
                        <td class="px-6 py-3 font-medium text-school-navy">{{ $grade->subject }}</td>
                        <td class="px-6 py-3">
                            @if ($grade->grade)
                            <span class="font-semibold {{ $grade->grade >= 70 ? 'text-school-green' : 'text-red-500' }}">{{ number_format($grade->grade, 2) }}</span>
                            @else
                            <span class="text-school-gray/50">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-school-gray">{{ $grade->period }}</td>
                        <td class="px-6 py-3 text-school-gray">{{ $grade->academic_year }}</td>
                        <td class="px-6 py-3 text-school-gray">{{ $grade->teacher->name ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12 px-6">
            <div class="w-16 h-16 bg-school-light rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <p class="text-school-gray font-semibold mb-1">Sin calificaciones</p>
            <p class="text-sm text-school-gray/60">Este alumno aún no tiene calificaciones registradas.</p>
        </div>
        @endif
    </div>
</div>
@endsection
