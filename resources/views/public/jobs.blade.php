@extends('layouts.app')

@section('title', 'Bolsa de Trabajo - Escuela')

@section('content')
<section class="pt-32 pb-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Bolsa de Trabajo</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Únete a Nuestro Equipo</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Forma parte de una institución educativa comprometida con la excelencia y la innovación.</p>
        </div>

        @if ($jobs->count() > 0)
        <div class="max-w-3xl mx-auto space-y-6">
            @foreach ($jobs as $job)
            <div class="bg-school-light rounded-2xl p-6 md:p-8 hover:shadow-lg transition-all border border-gray-100" x-data="{ open: false }">
                <div class="flex items-start justify-between cursor-pointer" @click="open = !open">
                    <div>
                        <h3 class="text-xl font-bold text-school-navy">{{ $job->title }}</h3>
                        <div class="flex flex-wrap gap-3 mt-2">
                            <span class="inline-flex items-center gap-1 text-sm text-school-gray">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $job->location ?? 'No especificada' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-sm text-school-gray">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $job->type }}
                            </span>
                            @if ($job->closing_date)
                            <span class="inline-flex items-center gap-1 text-sm text-school-gray">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Cierra: {{ $job->closing_date->format('d/m/Y') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-school-gray flex-shrink-0 transition" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div x-show="open" x-collapse class="mt-6 pt-6 border-t border-gray-200">
                    <div class="prose prose-sm max-w-none text-school-gray">
                        <h4 class="font-semibold text-school-navy">Descripción</h4>
                        <p>{{ $job->description }}</p>
                        @if ($job->requirements)
                        <h4 class="font-semibold text-school-navy mt-4">Requisitos</h4>
                        <p>{{ $job->requirements }}</p>
                        @endif
                    </div>
                    <div class="mt-6 bg-school-light rounded-xl p-6" x-data="{ showForm: false }">
                        <button @click="showForm = !showForm" class="inline-flex items-center gap-2 px-6 py-3 bg-school-blue text-white font-semibold rounded-xl hover:bg-school-blue/90 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Aplicar ahora
                        </button>
                        <form x-show="showForm" x-collapse method="POST" action="{{ route('jobs.apply') }}" class="mt-6 space-y-5 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm" data-validate enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="job_posting_id" value="{{ $job->id }}">
                            <div class="grid sm:grid-cols-2 gap-5">
                                <div class="group">
                                    <label class="block text-sm font-semibold text-school-navy mb-1.5">Nombre completo *</label>
                                    <div class="relative">
                                        <input type="text" name="name" required
                                            class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                </div>
                                <div class="group">
                                    <label class="block text-sm font-semibold text-school-navy mb-1.5">Correo electrónico *</label>
                                    <div class="relative">
                                        <input type="email" name="email" required
                                            class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-5">
                                <div class="group">
                                    <label class="block text-sm font-semibold text-school-navy mb-1.5">Teléfono *</label>
                                    <div class="relative">
                                        <input type="tel" name="phone" required
                                            class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="group">
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">¿Por qué te interesa esta posición? *</label>
                                <div class="relative">
                                    <textarea name="message" rows="4" required
                                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none"></textarea>
                                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                </div>
                            </div>
                            <div class="group">
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">CV (PDF, DOC o DOCX, máx. 5MB)</label>
                                <input type="file" name="cv" accept=".pdf,.doc,.docx"
                                    class="w-full px-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition bg-school-light/50 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-school-blue/10 file:text-school-blue file:font-semibold hover:file:bg-school-blue/20">
                            </div>
                            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Enviar solicitud
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-20 h-20 text-school-gray/30 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <h3 class="text-2xl font-bold text-school-navy mb-2">No hay vacantes disponibles</h3>
            <p class="text-school-gray">Actualmente no tenemos posiciones abiertas. Te invitamos a consultar más tarde.</p>
        </div>
        @endif
    </div>
</section>
@endsection
