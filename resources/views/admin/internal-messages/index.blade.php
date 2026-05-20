@extends('layouts.admin')

@section('title', 'Mensajes Internos')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-school-gray">Bandeja de mensajes internos.</p>
        <p class="text-xs text-school-gray/60 mt-1">{{ $messages->count() }} mensajes</p>
    </div>
    <a href="{{ route('admin.internal-messages.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nuevo Mensaje
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($messages->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Dirección</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Asunto</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Mensaje</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($messages as $msg)
                @php $isIncoming = $msg->receiver_id === auth()->id(); @endphp
                <tr class="hover:bg-school-light/50 transition-all duration-200 {{ !$msg->is_read && $isIncoming ? 'bg-school-blue/5' : '' }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl {{ $isIncoming ? 'bg-school-green/10' : 'bg-school-orange/10' }} flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 {{ $isIncoming ? 'text-school-green' : 'text-school-orange' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if ($isIncoming)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                    @endif
                                </svg>
                            </div>
                            <div>
                                @if ($isIncoming)
                                <span class="font-semibold {{ !$msg->is_read ? 'text-school-navy' : 'text-school-gray' }}">{{ $msg->sender->name }}</span>
                                <p class="text-xs text-school-gray/60">Recibido</p>
                                @else
                                <span class="font-semibold text-school-navy">{{ $msg->receiver->name }}</span>
                                <p class="text-xs text-school-gray/60">Enviado</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-medium {{ !$msg->is_read && $isIncoming ? 'text-school-navy' : 'text-school-gray' }}">{{ $msg->subject }}</span>
                    </td>
                    <td class="px-6 py-4 text-school-gray max-w-xs truncate">{{ Str::limit($msg->body, 60) }}</td>
                    <td class="px-6 py-4 text-school-gray text-nowrap text-xs">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        @if (!$msg->is_read && $isIncoming)
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-school-orange rounded-full"></span>
                            Sin leer
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Leído
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.internal-messages.show', $msg) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Ver
                            </a>
                            <form action="{{ route('admin.internal-messages.destroy', $msg) }}" method="POST"
                                  data-confirm="¿Eliminar este mensaje?"
                                  data-text="Se eliminará permanentemente este mensaje.">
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
        <p class="text-sm text-school-gray/60">Los mensajes internos aparecerán aquí.</p>
    </div>
    @endif
</div>
@endsection
