@extends('layouts.admin')

@section('title', 'Alumnos')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-school-gray">Gestiona los alumnos inscritos en la escuela.</p>
        <p class="text-xs text-school-gray/60 mt-1">{{ $students->count() }} registrados</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Agregar Alumno
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($students->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Nivel</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Grupo</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Contacto</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Tutor</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($students as $student)
                <tr class="hover:bg-school-light/50 transition-all duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                {{ substr($student->name, 0, 1) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.students.show', $student) }}" class="font-semibold text-school-navy hover:text-school-blue transition">{{ $student->name }}</a>
                                @if ($student->birth_date)
                                <p class="text-xs text-school-gray/60">{{ $student->birth_date->format('d/m/Y') }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-school-light-blue/10 text-school-light-blue text-xs rounded-full font-medium">{{ $student->level }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if ($student->group)
                        <span class="px-3 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">{{ $student->group->name }}</span>
                        @else
                        <span class="text-school-gray/50 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if ($student->email)
                        <a href="mailto:{{ $student->email }}" class="text-school-blue hover:text-school-blue/80 transition text-xs">{{ $student->email }}</a>
                        @endif
                        @if ($student->phone)
                        <p class="text-xs text-school-gray">{{ $student->phone }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if ($student->guardian_name)
                        <p class="font-medium text-school-navy text-xs">{{ $student->guardian_name }}</p>
                        <p class="text-xs text-school-gray">{{ $student->guardian_phone ?? '—' }}</p>
                        @else
                        <span class="text-school-gray/50 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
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
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.students.show', $student) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Ver
                            </a>
                            <a href="{{ route('admin.students.edit', $student) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                                  data-confirm="¿Eliminar este alumno?"
                                  data-text="Se eliminará permanentemente a {{ $student->name }}.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 bg-red-50 text-red-500 rounded-xl hover:bg-red-100 font-medium transition text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-16 px-6">
        <div class="w-20 h-20 bg-school-light rounded-2xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">No hay alumnos registrados</p>
        <p class="text-sm text-school-gray/60">Comienza agregando el primer alumno.</p>
    </div>
    @endif
</div>
@endsection
