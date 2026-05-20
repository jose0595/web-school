@extends('layouts.app')

@section('title', 'Modelo Educativo - Escuela')

@section('content')
<section class="pt-32 pb-24 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Modelo Educativo</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestra Filosofía Educativa</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Un modelo pedagógico integral que prepara a los estudiantes para los desafíos del mañana.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mb-20">
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="w-14 h-14 bg-school-light-blue/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-xl font-bold text-school-navy mb-4">Estilo Educativo</h3>
                <p class="text-school-gray leading-relaxed">Nuestro estilo educativo se centra en el aprendizaje activo y significativo. Fomentamos la curiosidad natural, el pensamiento crítico y la creatividad a través de metodologías participativas que ponen al estudiante en el centro del proceso de aprendizaje.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="w-14 h-14 bg-school-green/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-school-navy mb-4">Metodología de Enseñanza</h3>
                <p class="text-school-gray leading-relaxed">Implementamos metodologías activas como el aprendizaje basado en proyectos (ABP), el aprendizaje cooperativo, el método Montessori en niveles iniciales, y la integración de tecnología educativa para potenciar el aprendizaje.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="w-14 h-14 bg-school-orange/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-school-navy mb-4">Competencias del Siglo XXI</h3>
                <p class="text-school-gray leading-relaxed">Desarrollamos las habilidades esenciales para el futuro: pensamiento crítico, creatividad, colaboración, comunicación, alfabetización digital, inteligencia emocional y conciencia global. Preparamos estudiantes para un mundo en constante cambio.</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-10 md:p-16 shadow-sm">
            <h3 class="text-2xl font-bold text-school-navy text-center mb-10">Competencias que Desarrollamos</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div class="w-16 h-16 bg-school-light-blue/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-light-blue/20 transition-all group-hover:-translate-y-1 duration-300">
                        <svg class="w-8 h-8 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Pensamiento Crítico</h4>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-school-orange/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-orange/20 transition-all group-hover:-translate-y-1 duration-300">
                        <svg class="w-8 h-8 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Creatividad</h4>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-school-green/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-green/20 transition-all group-hover:-translate-y-1 duration-300">
                        <svg class="w-8 h-8 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Colaboración</h4>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-school-blue/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-school-blue/20 transition-all group-hover:-translate-y-1 duration-300">
                        <svg class="w-8 h-8 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Comunicación</h4>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
