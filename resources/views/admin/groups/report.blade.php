@extends('layouts.admin')

@section('title', 'Concentrado de Calificaciones por Grupo')

@section('content')
<div class="mb-6">
    <p class="text-school-gray">Reporte general de calificaciones agrupadas por grupo escolar.</p>
</div>

@forelse ($gradesByGroup as $item)
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 mb-6">
    <div class="bg-gradient-to-r from-school-orange to-school-brown px-8 py-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-white">{{ $item['group']->name }}</h2>
                <div class="flex items-center gap-3 mt-1">
                    <span class="px-3 py-0.5 bg-white/20 text-white text-xs rounded-full font-medium">{{ $item['group']->level }}</span>
                    <span class="text-white/70 text-sm">Maestro: {{ $item['group']->teacher->name ?? '—' }}</span>
                    <span class="text-white/70 text-sm">Año: {{ $item['group']->academic_year }}</span>
                </div>
            </div>
            <div class="text-right text-white/80 text-sm">
                <p>{{ $item['studentCount'] }} alumnos</p>
                <p>{{ $item['gradeCount'] }} calificaciones</p>
            </div>
        </div>
    </div>

    @if ($item['gradeCount'] > 0)
    <div class="p-6">
        <h3 class="font-bold text-school-navy mb-4">Resumen por Materia</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-8">
            @foreach ($item['subjects'] as $subject => $data)
            <div class="bg-school-light rounded-xl p-4 border border-gray-100">
                <p class="text-sm font-semibold text-school-navy mb-2">{{ $subject }}</p>
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span class="text-school-gray">Promedio:</span>
                        <span class="font-bold {{ $data['avg'] >= 70 ? 'text-school-green' : 'text-red-500' }}">{{ number_format($data['avg'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-school-gray">Registros:</span>
                        <span class="font-medium">{{ $data['count'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-school-green">Aprobados:</span>
                        <span class="font-medium text-school-green">{{ $data['passed'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-red-500">Reprobados:</span>
                        <span class="font-medium text-red-500">{{ $data['failed'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <h3 class="font-bold text-school-navy mb-4">Calificaciones por Alumno</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-4 py-3 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Alumno</th>
                        @foreach ($item['subjects'] as $subject => $data)
                        <th class="px-4 py-3 text-center font-semibold text-school-gray text-xs uppercase tracking-wider">{{ $subject }}</th>
                        @endforeach
                        <th class="px-4 py-3 text-center font-semibold text-school-gray text-xs uppercase tracking-wider">Promedio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($item['studentGrades'] as $studentId => $sg)
                    <tr class="hover:bg-school-light/50 transition-all duration-200">
                        <td class="px-4 py-3 font-medium text-school-navy">{{ $sg['name'] }}</td>
                        @php $sum = 0; $count = 0; @endphp
                        @foreach ($item['subjects'] as $subject => $data)
                        <td class="px-4 py-3 text-center">
                            @if (isset($sg['grades'][$subject]))
                                @php $val = $sg['grades'][$subject]; $sum += $val; $count++; @endphp
                                <span class="font-semibold {{ $val >= 70 ? 'text-school-green' : 'text-red-500' }}">{{ number_format($val, 2) }}</span>
                            @else
                                <span class="text-school-gray/50">—</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="px-4 py-3 text-center">
                            @if ($count > 0)
                            @php $avg = $sum / $count; @endphp
                            <span class="font-bold {{ $avg >= 70 ? 'text-school-green' : 'text-red-500' }}">{{ number_format($avg, 2) }}</span>
                            @else
                            <span class="text-school-gray/50">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="text-center py-12 px-6">
        <div class="w-16 h-16 bg-school-light rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">Sin calificaciones</p>
        <p class="text-sm text-school-gray/60">Este grupo aún no tiene calificaciones registradas.</p>
    </div>
    @endif
</div>
@empty
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
    <div class="w-20 h-20 bg-school-light rounded-2xl flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    </div>
    <p class="text-school-gray font-semibold mb-1">No hay grupos registrados</p>
    <p class="text-sm text-school-gray/60">Crea grupos y registra calificaciones para ver el concentrado.</p>
</div>
@endforelse
@endsection
