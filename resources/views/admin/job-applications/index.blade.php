@extends('layouts.admin')

@section('title', 'Solicitudes de Trabajo')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($applications->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Vacante</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Contacto</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">CV</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($applications as $app)
                <tr class="hover:bg-school-light/50 transition-all duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-school-brown to-amber-700 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                {{ substr($app->name, 0, 1) }}
                            </div>
                            <span class="font-semibold text-school-navy">{{ $app->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-school-blue/10 text-school-blue text-xs rounded-full font-medium">{{ $app->jobPosting->title }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-school-gray"><a href="mailto:{{ $app->email }}" class="hover:text-school-blue transition">{{ $app->email }}</a></p>
                        <p class="text-xs text-school-gray">{{ $app->phone }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if ($app->cv)
                            <a href="{{ asset('storage/' . $app->cv) }}" target="_blank" class="inline-flex items-center gap-1 text-school-blue hover:text-school-blue/80 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Ver CV
                            </a>
                        @else
                            <span class="text-school-gray/50 text-xs">Sin CV</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-school-gray text-nowrap">
                        {{ $app->created_at->format('d/m/Y') }}
                        @if ($app->documents_submitted)
                            <span class="ml-2 inline-flex items-center gap-0.5 text-xs text-school-green font-medium" title="Documentos enviados">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                docs
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if (in_array($app->status, ['hired', 'rejected']))
                            @if ($app->status === 'hired')
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Contratado
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-50 text-red-500 text-xs rounded-full font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Rechazado
                                </span>
                            @endif
                            <span class="text-xs text-school-gray/60 ml-1">cerrado</span>
                        @elseif ($app->status === 'interview')
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-brown/10 text-school-brown text-xs rounded-full font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Entrevista
                            </span>
                        @elseif ($app->status === 'reviewed')
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-light-blue/10 text-school-light-blue text-xs rounded-full font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Revisado
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">
                                <span class="w-1.5 h-1.5 bg-school-orange rounded-full"></span>
                                Pendiente
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.job-applications.show', $app) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Ver
                            </a>
                            <form action="{{ route('admin.job-applications.destroy', $app) }}" method="POST"
                                  data-confirm="¿Eliminar esta solicitud?"
                                  data-text="Se eliminará permanentemente la solicitud de {{ $app->name }}.">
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
        <p class="text-school-gray font-semibold mb-1">No hay solicitudes de trabajo</p>
        <p class="text-sm text-school-gray/60">Las postulaciones del sitio público aparecerán aquí.</p>
    </div>
    @endif
</div>
@endsection