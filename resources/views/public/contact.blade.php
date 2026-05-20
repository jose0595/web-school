@extends('layouts.app')

@section('title', 'Contacto - Escuela')

@section('content')
<section id="contacto" class="pt-32 pb-24 bg-gradient-to-b from-white to-school-light/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Contacto</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Estamos para Ayudarte</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Ponte en contacto con nosotros. Resolveremos todas tus dudas.</p>
        </div>

        @if (session('success'))
        <div class="max-w-3xl mx-auto mb-8 p-4 bg-school-green/10 border-l-4 border-school-green text-school-green rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-12 max-w-5xl mx-auto">
            <div>
                <form method="POST" action="{{ route('contacto') }}" class="bg-white rounded-3xl p-8 md:p-10 space-y-6 shadow-xl border border-gray-100" data-validate>
                    @csrf
                    <div class="group">
                        <label for="name" class="block text-sm font-semibold text-school-navy mb-2">Nombre completo *</label>
                        <div class="relative">
                            <input type="text" name="name" id="name" required
                                class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="Tu nombre">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div class="group">
                            <label for="email" class="block text-sm font-semibold text-school-navy mb-2">Correo electrónico *</label>
                            <div class="relative">
                                <input type="email" name="email" id="email" required
                                    class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                    placeholder="correo@ejemplo.com">
                                <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <div class="group">
                            <label for="phone" class="block text-sm font-semibold text-school-navy mb-2">Teléfono</label>
                            <div class="relative">
                                <input type="tel" name="phone" id="phone"
                                    class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                    placeholder="999 123 4567">
                                <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                        </div>
                    </div>
                    <div class="group">
                        <label for="message" class="block text-sm font-semibold text-school-navy mb-2">Mensaje *</label>
                        <div class="relative">
                            <textarea name="message" id="message" rows="5" required
                                class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none"
                                placeholder="Escribe tu mensaje aquí..."></textarea>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Enviar mensaje
                    </button>
                </form>
            </div>

            <div class="space-y-8">
                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 bg-school-light-blue/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-school-light-blue/20 transition-all">
                        <svg class="w-6 h-6 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Dirección</h4>
                        <p class="text-school-gray">Av. Principal 123, Col. Centro<br>Ciudad, CP 97000</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 bg-school-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-school-orange/20 transition-all">
                        <svg class="w-6 h-6 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Teléfono</h4>
                        <p class="text-school-gray">+52 999 123 4567<br>+52 999 765 4321</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 bg-school-green/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-school-green/20 transition-all">
                        <svg class="w-6 h-6 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Correo Electrónico</h4>
                        <p class="text-school-gray">contacto@escuela.edu.mx<br>admisiones@escuela.edu.mx</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 bg-school-blue/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-school-blue/20 transition-all">
                        <svg class="w-6 h-6 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Horario</h4>
                        <p class="text-school-gray">Lunes a Viernes: 7:30 AM - 2:30 PM<br>Kinder: 8:00 AM - 1:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
