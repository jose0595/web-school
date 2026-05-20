@extends('layouts.app')

@section('title', 'Escuela - Formando el Futuro')

@section('content')
<section id="hero" class="relative min-h-screen flex items-center pt-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-school-blue via-school-navy to-school-dark"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-10 w-72 h-72 bg-school-light-blue rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-school-green rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/3 w-48 h-48 bg-school-orange rounded-full blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="inline-block px-4 py-2 bg-school-green/20 text-school-green text-sm font-semibold rounded-full mb-6">Excelencia Educativa</span>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6">
                    Formando el<br>
                    <span class="text-gradient">Futuro</span> Hoy
                </h1>
                <p class="text-lg text-white/70 leading-relaxed mb-10 max-w-xl">
                    Una educación integral que desarrolla el potencial único de cada estudiante en un ambiente de calidez, innovación y valores.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-school-orange text-white font-semibold rounded-xl hover:bg-school-orange/90 transition-all shadow-lg shadow-school-orange/25 hover:shadow-xl hover:shadow-school-orange/30 hover:-translate-y-0.5">
                        Conócenos
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <a href="{{ route('admissions') }}" class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white/20 text-white font-semibold rounded-xl hover:bg-white/10 transition-all hover:border-white/40">
                        Admisiones
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center">
                <div class="relative">
                    <div class="w-96 h-96 bg-school-light-blue/20 rounded-full absolute -top-10 -left-10 blur-2xl animate-pulse"></div>
                    <div class="relative grid grid-cols-2 gap-4">
                        <div class="space-y-4 pt-12">
                            <div class="glass rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                                <div class="text-3xl font-bold text-school-green">25+</div>
                                <div class="text-sm text-white/60 mt-1">Años de experiencia</div>
                            </div>
                            <div class="glass rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                                <div class="text-3xl font-bold text-school-light-blue">500+</div>
                                <div class="text-sm text-white/60 mt-1">Estudiantes</div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="glass rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                                <div class="text-3xl font-bold text-school-orange">98%</div>
                                <div class="text-sm text-white/60 mt-1">Satisfacción</div>
                            </div>
                            <div class="glass rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                                <div class="text-3xl font-bold text-school-green">40+</div>
                                <div class="text-sm text-white/60 mt-1">Maestros</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">¿Por qué elegirnos?</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Razones para Estudiar con Nosotros</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Descubre lo que hace única a nuestra institución educativa.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-20 h-20 bg-school-blue/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-school-blue/20 transition-all group-hover:-translate-y-1 duration-300">
                    <svg class="w-10 h-10 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-lg font-bold text-school-navy mb-3">Excelencia Académica</h3>
                <p class="text-school-gray text-sm leading-relaxed">Programa educativo actualizado con los más altos estándares de calidad y planes de estudio innovadores.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-school-light-blue/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-school-light-blue/20 transition-all group-hover:-translate-y-1 duration-300">
                    <svg class="w-10 h-10 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-school-navy mb-3">Programa Bilingüe</h3>
                <p class="text-school-gray text-sm leading-relaxed">Inmersión en inglés desde nivel kinder con certificación internacional y maestros nativos certificados.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-school-green/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-school-green/20 transition-all group-hover:-translate-y-1 duration-300">
                    <svg class="w-10 h-10 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-school-navy mb-3">Formación Integral</h3>
                <p class="text-school-gray text-sm leading-relaxed">Desarrollamos habilidades académicas, deportivas, artísticas y socioemocionales en nuestros estudiantes.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-school-orange/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-school-orange/20 transition-all group-hover:-translate-y-1 duration-300">
                    <svg class="w-10 h-10 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-school-navy mb-3">Grupos Reducidos</h3>
                <p class="text-school-gray text-sm leading-relaxed">Atención personalizada con grupos pequeños que permiten un seguimiento individual de cada estudiante.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="w-full aspect-[4/3] bg-gradient-to-br from-school-blue to-school-navy rounded-3xl overflow-hidden shadow-2xl">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-32 h-32 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-8">
                        <span class="text-white/80 text-sm font-medium">Experiencia educativa única</span>
                    </div>
                </div>
                <div class="absolute -bottom-6 -right-6 bg-school-orange rounded-2xl p-6 shadow-xl hidden md:block">
                    <div class="text-3xl font-bold text-white">25+</div>
                    <div class="text-white/80 text-sm">Años de legado</div>
                </div>
            </div>
            <div>
                <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Nuestra Historia</span>
                <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Comprometidos con la Educación</h2>
                <p class="text-school-gray leading-relaxed mb-6">Desde 1998, hemos sido parte fundamental en la formación de miles de estudiantes, guiándolos hacia un futuro brillante con una educación de calidad, valores sólidos y una visión global.</p>
                <div class="grid grid-cols-3 gap-6 mb-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-school-blue">500+</div>
                        <div class="text-sm text-school-gray">Estudiantes</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-school-orange">40+</div>
                        <div class="text-sm text-school-gray">Docentes</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-school-green">2</div>
                        <div class="text-sm text-school-gray">Niveles</div>
                    </div>
                </div>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-school-blue text-white font-semibold rounded-xl hover:bg-school-blue/90 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                    Conoce más sobre nosotros
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-8">
            <a href="{{ route('levels') }}" class="group relative bg-gradient-to-br from-school-light-blue to-school-blue rounded-3xl p-8 overflow-hidden hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Kinder</h3>
                    <p class="text-white/70 text-sm mb-6">3 a 5 años</p>
                    <span class="inline-flex items-center gap-2 text-white font-semibold group-hover:gap-3 transition-all">
                        Ver más
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </a>

            <a href="{{ route('levels') }}" class="group relative bg-gradient-to-br from-school-orange to-school-orange/80 rounded-3xl p-8 overflow-hidden hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Primaria</h3>
                    <p class="text-white/70 text-sm mb-6">6 a 11 años</p>
                    <span class="inline-flex items-center gap-2 text-white font-semibold group-hover:gap-3 transition-all">
                        Ver más
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </a>

            <a href="{{ route('admissions') }}" class="group relative bg-gradient-to-br from-school-green to-school-green/80 rounded-3xl p-8 overflow-hidden hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Admisiones</h3>
                    <p class="text-white/70 text-sm mb-6">Proceso 2026</p>
                    <span class="inline-flex items-center gap-2 text-white font-semibold group-hover:gap-3 transition-all">
                        Inscribirme
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="py-24 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Testimonios</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Lo que Dicen Nuestros Padres</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">La opinión de nuestra comunidad es nuestro mejor respaldo.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="flex gap-1 mb-4">
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="text-school-gray leading-relaxed mb-6">"La mejor decisión que hemos tomado. Nuestro hijo ha crecido académica y emocionalmente. El equipo docente es excepcional."</p>
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                    <div class="w-10 h-10 bg-school-blue/10 rounded-full flex items-center justify-center">
                        <span class="text-sm font-bold text-school-blue">MC</span>
                    </div>
                    <div>
                        <p class="font-semibold text-school-navy text-sm">María C.</p>
                        <p class="text-xs text-school-gray">Madre de familia</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="flex gap-1 mb-4">
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="text-school-gray leading-relaxed mb-6">"El programa bilingüe y la formación en valores son incomparables. Mis dos hijos estudian aquí y estamos encantados con los resultados."</p>
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                    <div class="w-10 h-10 bg-school-orange/10 rounded-full flex items-center justify-center">
                        <span class="text-sm font-bold text-school-orange">RL</span>
                    </div>
                    <div>
                        <p class="font-semibold text-school-navy text-sm">Roberto L.</p>
                        <p class="text-xs text-school-gray">Padre de familia</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="flex gap-1 mb-4">
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-5 h-5 text-school-orange" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="text-school-gray leading-relaxed mb-6">"La atención personalizada y el seguimiento académico son increíbles. Los maestros realmente conocen a cada alumno y sus necesidades."</p>
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                    <div class="w-10 h-10 bg-school-green/10 rounded-full flex items-center justify-center">
                        <span class="text-sm font-bold text-school-green">AG</span>
                    </div>
                    <div>
                        <p class="font-semibold text-school-navy text-sm">Ana G.</p>
                        <p class="text-xs text-school-gray">Madre de familia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-gradient-to-br from-school-blue to-school-navy">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-school-green font-semibold text-sm uppercase tracking-widest">Contacto</span>
        <h2 class="text-4xl sm:text-5xl font-bold text-white mt-4 mb-6">¿Listo para Formar Parte?</h2>
        <p class="text-white/60 max-w-2xl mx-auto text-lg mb-10">Solicita una entrevista informativa y descubre todo lo que podemos ofrecer a tu hijo.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-school-orange text-white font-semibold rounded-xl hover:bg-school-orange/90 transition-all shadow-lg shadow-school-orange/25 hover:shadow-xl hover:-translate-y-0.5">
                Contáctanos
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <a href="{{ route('admissions') }}" class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white/20 text-white font-semibold rounded-xl hover:bg-white/10 transition-all hover:border-white/40">
                Proceso de Admisión
            </a>
        </div>
    </div>
</section>

<section class="py-16 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Síguenos</span>
        <h2 class="text-3xl font-bold text-school-navy mt-4 mb-8">Redes Sociales</h2>
        <p class="text-school-gray max-w-xl mx-auto mb-10">Mantente conectado con nuestra comunidad a través de nuestras redes sociales.</p>
        <div class="flex justify-center gap-6">
            <a href="#" class="w-16 h-16 bg-school-blue text-white rounded-2xl flex items-center justify-center hover:bg-school-orange hover:text-white transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 duration-300">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" class="w-16 h-16 bg-school-blue text-white rounded-2xl flex items-center justify-center hover:bg-school-orange hover:text-white transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 duration-300">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
            </a>
            <a href="#" class="w-16 h-16 bg-school-blue text-white rounded-2xl flex items-center justify-center hover:bg-school-orange hover:text-white transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 duration-300">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102.144-6.784.144-8.883 0C5.282 16.736 5.017 15.622 5 12c.017-3.629.285-4.736 2.558-4.892 2.099-.144 6.782-.144 8.883 0C18.718 7.264 18.983 8.378 19 12c-.017 3.629-.285 4.736-2.559 4.892zM10 9.658l4.917 2.338L10 14.342V9.658z"/></svg>
            </a>
            <a href="#" class="w-16 h-16 bg-school-blue text-white rounded-2xl flex items-center justify-center hover:bg-school-orange hover:text-white transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 duration-300">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
            </a>
        </div>
    </div>
</section>
@endsection
