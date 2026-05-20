@extends('layouts.admin')

@section('title', 'Solicitudes de Admisión')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($admissions->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estudiante</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Padre/Tutor</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Contacto</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Nivel</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($admissions as $admission)
                <tr class="hover:bg-school-light/50 transition-all duration-200">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-school-navy">{{ $admission->student_name }}</p>
                        <p class="text-xs text-school-gray">{{ $admission->student_age }} años</p>
                    </td>
                    <td class="px-6 py-4 font-medium text-school-navy">{{ $admission->parent_name }}</td>
                    <td class="px-6 py-4">
                        <p class="text-school-gray"><a href="mailto:{{ $admission->parent_email }}" class="hover:text-school-blue transition">{{ $admission->parent_email }}</a></p>
                        <p class="text-xs text-school-gray">{{ $admission->parent_phone }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-school-blue/10 text-school-blue text-xs rounded-full font-medium">{{ $admission->level }}</span>
                    </td>
                    <td class="px-6 py-4 text-school-gray text-nowrap">
                        {{ $admission->created_at->format('d/m/Y') }}
                        @if ($admission->documents_submitted)
                            <span class="ml-2 inline-flex items-center gap-0.5 text-xs text-school-green font-medium" title="Documentos enviados">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                docs
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if (in_array($admission->status, ['accepted', 'rejected']))
                            @if ($admission->status === 'accepted')
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Aceptada
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-50 text-red-500 text-xs rounded-full font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Rechazada
                                </span>
                            @endif
                            <span class="text-xs text-school-gray/60 ml-1">cerrado</span>
                        @else
                            @php
                                $admOpts = ['pending' => ['in_review' => 'En revisión', 'rejected' => 'Rechazada'], 'in_review' => ['accepted' => 'Aceptada', 'rejected' => 'Rechazada']];
                            @endphp
                            <form method="POST" action="{{ route('admin.admissions.update', $admission) }}" class="inline">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()"
                                    class="text-xs rounded-lg border-0 font-medium px-2 py-1 {{ $admission->status === 'in_review' ? 'bg-school-light-blue/10 text-school-light-blue' : 'bg-school-orange/10 text-school-orange' }}">
                                    @foreach ($admOpts[$admission->status] ?? [] as $val => $label)
                                        <option value="{{ $val }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.admissions.show', $admission) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Ver
                            </a>
                            <form action="{{ route('admin.admissions.destroy', $admission) }}" method="POST"
                                  data-confirm="¿Eliminar esta solicitud?"
                                  data-text="Se eliminará permanentemente la solicitud de {{ $admission->student_name }}.">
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
            <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">No hay solicitudes de admisión</p>
        <p class="text-sm text-school-gray/60">Las solicitudes del formulario de admisiones aparecerán aquí.</p>
    </div>
    @endif
</div>
@endsection
