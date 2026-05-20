@extends('layouts.admin')

@section('title', 'Mensajes')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($messages->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Correo</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Teléfono</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Mensaje</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($messages as $msg)
                <tr class="hover:bg-school-light/50 transition-all duration-200 {{ !$msg->is_read ? 'bg-school-blue/5' : '' }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white font-bold text-sm shadow-sm {{ !$msg->is_read ? 'ring-2 ring-school-blue/20' : '' }}">
                                {{ substr($msg->name, 0, 1) }}
                            </div>
                            <span class="font-semibold {{ !$msg->is_read ? 'text-school-navy' : 'text-school-gray' }}">{{ $msg->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4"><a href="mailto:{{ $msg->email }}" class="text-school-blue hover:text-school-blue/80 transition">{{ $msg->email }}</a></td>
                    <td class="px-6 py-4 text-school-gray">{{ $msg->phone ?? '—' }}</td>
                    <td class="px-6 py-4 text-school-gray max-w-xs truncate">{{ $msg->message }}</td>
                    <td class="px-6 py-4 text-school-gray text-nowrap">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        @if ($msg->is_read)
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Leído
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-school-orange rounded-full"></span>
                            Nuevo
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Ver
                            </a>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST"
                                  data-confirm="¿Eliminar este mensaje?"
                                  data-text="Se eliminará permanentemente el mensaje de {{ $msg->name }}.">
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
            <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">No hay mensajes</p>
        <p class="text-sm text-school-gray/60">Los mensajes del formulario de contacto aparecerán aquí.</p>
    </div>
    @endif
</div>
@endsection
