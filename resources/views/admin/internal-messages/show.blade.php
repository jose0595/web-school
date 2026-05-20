@extends('layouts.admin')

@section('title', $internalMessage->subject)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.internal-messages.index') }}" class="inline-flex items-center gap-2 text-school-gray hover:text-school-blue transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a mensajes
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
        <div class="flex items-start justify-between mb-6">
            <div>
                <div class="flex items-center gap-4 mb-4">
                    @php
                        $person = $internalMessage->sender_id === auth()->id() ? $internalMessage->receiver : $internalMessage->sender;
                    @endphp
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white text-2xl font-bold shadow-sm">
                        {{ substr($person->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-school-navy">{{ $internalMessage->subject }}</h2>
                        <div class="flex items-center gap-2 mt-1 text-sm text-school-gray">
                            @if ($internalMessage->sender_id === auth()->id())
                            <span>Para: <span class="font-medium text-school-navy">{{ $internalMessage->receiver->name }}</span></span>
                            @else
                            <span>De: <span class="font-medium text-school-navy">{{ $internalMessage->sender->name }}</span></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <span class="text-sm text-school-gray bg-school-light px-3 py-1.5 rounded-lg flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $internalMessage->created_at->format('d/m/Y H:i') }}
            </span>
        </div>

        @if ($internalMessage->read_at)
        <div class="flex items-center gap-2 text-xs text-school-gray/60 mb-4">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            Leído el {{ $internalMessage->read_at->format('d/m/Y H:i') }}
        </div>
        @endif

        <div class="bg-school-light rounded-2xl p-6 md:p-8 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Mensaje
            </h3>
            <div class="prose prose-sm max-w-none">
                <p class="text-school-dark leading-relaxed whitespace-pre-wrap">{{ $internalMessage->body }}</p>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <a href="{{ route('admin.internal-messages.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Responder
            </a>
            <form action="{{ route('admin.internal-messages.destroy', $internalMessage) }}" method="POST" class="ml-auto"
                  data-confirm="¿Eliminar este mensaje?"
                  data-text="Se eliminará permanentemente este mensaje.">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 text-red-500 font-semibold hover:text-red-600 transition border border-red-200 rounded-xl hover:bg-red-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
