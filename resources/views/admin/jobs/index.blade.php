@extends('layouts.admin')

@section('title', 'Vacantes')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-school-gray">Gestiona las vacantes de trabajo disponibles.</p>
        <p class="text-xs text-school-gray/60 mt-1">{{ $jobs->count() }} publicadas</p>
    </div>
    <a href="{{ route('admin.jobs.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-orange to-orange-600 text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nueva Vacante
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($jobs->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Título</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Ubicación</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Cierre</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($jobs as $job)
                <tr class="hover:bg-school-light/50 transition-all duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-school-orange to-orange-500 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                {{ substr($job->title, 0, 1) }}
                            </div>
                            <span class="font-semibold text-school-navy">{{ $job->title }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-school-blue/10 text-school-blue text-xs rounded-full font-medium">{{ $job->type }}</span>
                    </td>
                    <td class="px-6 py-4 text-school-gray">{{ $job->location ?? '—' }}</td>
                    <td class="px-6 py-4 text-school-gray text-nowrap">{{ $job->closing_date ? $job->closing_date->format('d/m/Y') : '—' }}</td>
                    <td class="px-6 py-4">
                        @if ($job->is_active)
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-school-green rounded-full"></span>
                            Activa
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-500 text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                            Inactiva
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.jobs.edit', $job) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                            <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST"
                                  data-confirm="¿Eliminar esta vacante?"
                                  data-text="Se eliminará permanentemente la vacante '{{ $job->title }}'.">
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
            <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">No hay vacantes publicadas</p>
        <p class="text-sm text-school-gray/60">Crea la primera vacante para recibir postulaciones.</p>
    </div>
    @endif
</div>
@endsection
