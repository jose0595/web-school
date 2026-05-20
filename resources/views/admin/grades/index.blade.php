@extends('layouts.admin')

@section('title', 'Calificaciones')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-school-gray">Gestiona las calificaciones de los alumnos.</p>
        <p class="text-xs text-school-gray/60 mt-1">{{ $grades->count() }} registradas</p>
    </div>
    <a href="{{ route('admin.grades.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Agregar Calificación
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($grades->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Alumno</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Grupo</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Materia</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Calificación</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Periodo</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Año</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Maestro</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($grades as $grade)
                <tr class="hover:bg-school-light/50 transition-all duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                {{ substr($grade->student->name, 0, 1) }}
                            </div>
                            <span class="font-semibold text-school-navy">{{ $grade->student->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if ($grade->group)
                        <span class="px-3 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">{{ $grade->group->name }}</span>
                        @else
                        <span class="text-school-gray/50 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-medium text-school-navy">{{ $grade->subject }}</td>
                    <td class="px-6 py-4">
                        @if ($grade->grade)
                        <span class="font-semibold {{ $grade->grade >= 70 ? 'text-school-green' : 'text-red-500' }}">{{ number_format($grade->grade, 2) }}</span>
                        @else
                        <span class="text-school-gray/50">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-school-gray">{{ $grade->period }}</td>
                    <td class="px-6 py-4 text-school-gray">{{ $grade->academic_year }}</td>
                    <td class="px-6 py-4 text-school-gray">{{ $grade->teacher->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.grades.edit', $grade) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                            <form action="{{ route('admin.grades.destroy', $grade) }}" method="POST"
                                  data-confirm="¿Eliminar esta calificación?"
                                  data-text="Se eliminará la calificación de {{ $grade->student->name }} en {{ $grade->subject }}.">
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
            <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">No hay calificaciones registradas</p>
        <p class="text-sm text-school-gray/60">Comienza agregando la primera calificación.</p>
    </div>
    @endif
</div>
@endsection
