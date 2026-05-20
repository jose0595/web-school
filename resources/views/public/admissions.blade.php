@extends('layouts.app')

@section('title', 'Admisiones - Escuela')

@section('content')
<section class="pt-32 pb-24 bg-gradient-to-br from-school-blue to-school-navy">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-green font-semibold text-sm uppercase tracking-widest">Admisiones</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-white mt-4 mb-6">Proceso de Admisión</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">Te acompañamos en cada paso para formar parte de nuestra comunidad educativa.</p>
        </div>

        <div class="grid md:grid-cols-4 gap-8 mb-16">
            <div class="text-center group">
                <div class="w-16 h-16 bg-school-green/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-green/30 transition-all group-hover:-translate-y-1 duration-300">
                    <span class="text-2xl font-bold text-school-green">1</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Solicitud</h3>
                <p class="text-white/60 text-sm">Completa el formulario de solicitud de admisión en línea o presencial.</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 bg-school-orange/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-orange/30 transition-all group-hover:-translate-y-1 duration-300">
                    <span class="text-2xl font-bold text-school-orange">2</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Entrevista</h3>
                <p class="text-white/60 text-sm">Entrevista con los padres y evaluación diagnóstica del estudiante.</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 bg-school-light-blue/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-light-blue/30 transition-all group-hover:-translate-y-1 duration-300">
                    <span class="text-2xl font-bold text-school-light-blue">3</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Documentación</h3>
                <p class="text-white/60 text-sm">Entrega de documentos requeridos y formalización de la inscripción.</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 bg-school-green/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-green/30 transition-all group-hover:-translate-y-1 duration-300">
                    <span class="text-2xl font-bold text-school-green">4</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">¡Bienvenido!</h3>
                <p class="text-white/60 text-sm">Integración al grupo y periodo de adaptación personalizado.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-gradient-to-b from-white to-school-light/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Solicitud</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Solicitar Admisión</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Completa el formulario y nos pondremos en contacto contigo para continuar con el proceso.</p>
        </div>

        @if (session('success'))
        <div class="max-w-3xl mx-auto mb-8 p-4 bg-school-green/10 border-l-4 border-school-green text-school-green rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        <div class="max-w-3xl mx-auto">
            <form method="POST" action="{{ route('admissions.store') }}" class="bg-white rounded-3xl p-8 md:p-12 space-y-6 shadow-xl border border-gray-100" data-validate>
                @csrf

                <div class="pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3 mb-1">
                        <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-school-navy">Datos del Padre o Tutor</h3>
                    </div>
                    <p class="text-sm text-school-gray ml-11">Información de contacto del solicitante</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="group">
                        <label for="parent_name" class="block text-sm font-semibold text-school-navy mb-2">Nombre completo *</label>
                        <div class="relative">
                            <input type="text" name="parent_name" id="parent_name" required value="{{ old('parent_name') }}"
                                class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="Tu nombre">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        @error('parent_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="parent_email" class="block text-sm font-semibold text-school-navy mb-2">Correo electrónico *</label>
                        <div class="relative">
                            <input type="email" name="parent_email" id="parent_email" required value="{{ old('parent_email') }}"
                                class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="correo@ejemplo.com">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        @error('parent_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="group">
                    <label for="parent_phone" class="block text-sm font-semibold text-school-navy mb-2">Teléfono *</label>
                    <div class="relative">
                        <input type="tel" name="parent_phone" id="parent_phone" required value="{{ old('parent_phone') }}"
                            class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                            placeholder="999 123 4567">
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    @error('parent_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3 mb-1">
                        <div class="w-8 h-8 bg-school-green/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-school-navy">Datos del Estudiante</h3>
                    </div>
                    <p class="text-sm text-school-gray ml-11">Información del alumno a inscribir</p>
                </div>

                <div class="grid sm:grid-cols-3 gap-6">
                    <div class="sm:col-span-2 group">
                        <label for="student_name" class="block text-sm font-semibold text-school-navy mb-2">Nombre del estudiante *</label>
                        <div class="relative">
                            <input type="text" name="student_name" id="student_name" required value="{{ old('student_name') }}"
                                class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="Nombre completo">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        @error('student_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="student_age" class="block text-sm font-semibold text-school-navy mb-2">Edad *</label>
                        <div class="relative">
                            <input type="number" name="student_age" id="student_age" required min="1" max="18" value="{{ old('student_age') }}"
                                class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="3">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @error('student_age') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="group">
                    <label for="level" class="block text-sm font-semibold text-school-navy mb-2">Nivel educativo *</label>
                    <div class="relative">
                        <select name="level" id="level" required
                            class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none">
                            <option value="">Seleccionar nivel...</option>
                            <option value="Kinder" {{ old('level') == 'Kinder' ? 'selected' : '' }}>Kinder (3 a 5 años)</option>
                            <option value="Primaria" {{ old('level') == 'Primaria' ? 'selected' : '' }}>Primaria (6 a 11 años)</option>
                        </select>
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                    @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="group">
                    <label for="message" class="block text-sm font-semibold text-school-navy mb-2">Mensaje adicional</label>
                    <div class="relative">
                        <textarea name="message" id="message" rows="4"
                            class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none"
                            placeholder="Cualquier información adicional que desees compartir...">{{ old('message') }}</textarea>
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-6 border-t border-gray-100">
                    <button type="submit"
                        class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Enviar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
