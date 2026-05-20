@extends('layouts.admin')

@section('title', 'Mensaje de ' . $message->name)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-2 text-school-gray hover:text-school-blue transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a mensajes
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
        <div class="flex items-start justify-between mb-8">
            <div>
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white text-2xl font-bold shadow-sm">
                        {{ substr($message->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-school-navy">{{ $message->name }}</h2>
                        <a href="mailto:{{ $message->email }}" class="text-school-blue hover:text-school-blue/80 transition font-medium">{{ $message->email }}</a>
                    </div>
                </div>
                @if ($message->phone)
                <div class="flex items-center gap-2 text-school-gray ml-18">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    {{ $message->phone }}
                </div>
                @endif
            </div>
            <span class="text-sm text-school-gray bg-school-light px-3 py-1.5 rounded-lg flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $message->created_at->format('d/m/Y H:i') }}
            </span>
        </div>

        <div class="bg-school-light rounded-2xl p-6 md:p-8 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Mensaje
            </h3>
            <div class="prose prose-sm max-w-none">
                <p class="text-school-dark leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <a href="mailto:{{ $message->email }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Responder por correo
            </a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="ml-auto"
                  data-confirm="¿Eliminar este mensaje?"
                  data-text="Se eliminará permanentemente el mensaje de {{ $message->name }}.">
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
