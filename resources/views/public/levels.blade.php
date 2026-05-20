@extends('layouts.app')

@section('title', 'Niveles Educativos - Escuela')

@section('content')
<section class="pt-32 pb-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Niveles Educativos</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestros Programas</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Ofrecemos una educación de calidad desde los primeros años hasta la formación primaria.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
            <div class="group bg-school-light rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all hover:-translate-y-2 duration-300">
                <div class="w-20 h-20 bg-school-light-blue/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-2">Kinder</h3>
                <p class="text-school-light-blue font-medium mb-6">Edades: 3 a 5 años</p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Aprendizaje basado en el juego y la exploración</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Desarrollo socioemocional y psicomotriz</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Inmersión temprana en inglés</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Grupos reducidos con atención personalizada</span>
                    </li>
                </ul>
                <a href="{{ route('admissions') }}" class="inline-flex items-center gap-2 text-school-light-blue font-semibold hover:gap-3 transition-all">
                    Solicitar información
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="group bg-school-light rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all hover:-translate-y-2 duration-300">
                <div class="w-20 h-20 bg-school-orange/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-2">Primaria</h3>
                <p class="text-school-orange font-medium mb-6">Edades: 6 a 11 años</p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Plan de estudios integral y actualizado</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Aprendizaje basado en proyectos interdisciplinarios</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Programa bilingüe con certificación internacional</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Laboratorio de ciencias, tecnología y robótica</span>
                    </li>
                </ul>
                <a href="{{ route('admissions') }}" class="inline-flex items-center gap-2 text-school-orange font-semibold hover:gap-3 transition-all">
                    Solicitar información
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
