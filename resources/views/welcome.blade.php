@extends('layouts.app')

@section('title', 'Escuela - Formando el Futuro')

@section('content')

{{-- HERO --}}
<section id="hero" class="relative min-h-screen flex items-center pt-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-school-navy via-school-navy to-school-dark"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-school-teal rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-school-gold rounded-full blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="inline-block px-4 py-2 bg-school-gold/20 text-school-gold text-sm font-semibold rounded-full mb-6">Excelencia Educativa</span>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6">
                    Formando el<br>
                    <span class="text-school-gold">Futuro</span> Hoy
                </h1>
                <p class="text-lg text-white/70 leading-relaxed mb-10 max-w-xl">
                    Una educación integral que desarrolla el potencial único de cada estudiante en un ambiente de calidez, innovación y valores.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#conocenos" class="inline-flex items-center gap-2 px-8 py-4 bg-school-gold text-school-navy font-semibold rounded-xl hover:bg-school-gold/90 transition shadow-lg shadow-school-gold/25">
                        Conócenos
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <a href="#admisiones" class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white/20 text-white font-semibold rounded-xl hover:bg-white/10 transition">
                        Admisiones
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center">
                <div class="relative">
                    <div class="w-96 h-96 bg-school-teal/20 rounded-full absolute -top-10 -left-10 blur-2xl"></div>
                    <div class="relative grid grid-cols-2 gap-4">
                        <div class="space-y-4 pt-12">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="text-3xl font-bold text-school-gold">25+</div>
                                <div class="text-sm text-white/60 mt-1">Años de experiencia</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="text-3xl font-bold text-school-gold">500+</div>
                                <div class="text-sm text-white/60 mt-1">Estudiantes</div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="text-3xl font-bold text-school-gold">98%</div>
                                <div class="text-sm text-white/60 mt-1">Satisfacción</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="text-3xl font-bold text-school-gold">40+</div>
                                <div class="text-sm text-white/60 mt-1">Maestros</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CONOCENOS --}}
<section id="conocenos" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Conócenos</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestra Escuela</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Somos una institución comprometida con la formación integral de nuestros estudiantes.</p>
        </div>

        {{-- MISION Y VISION --}}
        <div class="grid md:grid-cols-2 gap-8 mb-20">
            <div class="group relative bg-school-light rounded-2xl p-8 hover:shadow-xl transition">
                <div class="absolute top-0 left-0 w-full h-1 bg-school-teal rounded-t-2xl"></div>
                <div class="w-14 h-14 bg-school-teal/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-4">Misión</h3>
                <p class="text-school-gray leading-relaxed">Formar estudiantes con pensamiento crítico, creativo y ético, preparados para enfrentar los retos del siglo XXI mediante una educación integral que combina excelencia académica, formación en valores y desarrollo socioemocional.</p>
            </div>
            <div class="group relative bg-school-light rounded-2xl p-8 hover:shadow-xl transition">
                <div class="absolute top-0 left-0 w-full h-1 bg-school-gold rounded-t-2xl"></div>
                <div class="w-14 h-14 bg-school-gold/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-4">Visión</h3>
                <p class="text-school-gray leading-relaxed">Ser reconocidos como la institución educativa líder en la región, destacando por nuestro modelo pedagógico innovador, nuestra comunidad inclusiva y nuestra contribución al desarrollo sostenible de la sociedad.</p>
            </div>
        </div>

        {{-- QUIENES SOMOS --}}
        <div class="bg-school-navy rounded-3xl p-10 md:p-16 mb-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Quiénes Somos</span>
                    <h3 class="text-3xl font-bold text-white mt-4 mb-6">Más de 25 años educando con excelencia</h3>
                    <div class="space-y-4 text-white/70">
                        <p>Fundada en 1998, nuestra escuela nació de la visión de un grupo de educadores apasionados por transformar la educación tradicional en una experiencia significativa y humana.</p>
                        <p>Hoy, somos una comunidad de más de 500 estudiantes, 40 maestros y personal administrativo comprometido con la formación de ciudadanos globales, conscientes y competentes.</p>
                        <p>Nuestro enfoque pedagógico combina las mejores prácticas educativas internacionales con un profundo respeto por nuestra cultura y valores locales.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                        <div class="text-3xl font-bold text-school-gold">500+</div>
                        <div class="text-sm text-white/60 mt-1">Alumnos</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                        <div class="text-3xl font-bold text-school-gold">40+</div>
                        <div class="text-sm text-white/60 mt-1">Maestros</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                        <div class="text-3xl font-bold text-school-gold">2</div>
                        <div class="text-sm text-white/60 mt-1">Niveles</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                        <div class="text-3xl font-bold text-school-gold">25+</div>
                        <div class="text-sm text-white/60 mt-1">Años</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PERSONAL --}}
        <div id="personal">
            <div class="text-center mb-12">
                <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Nuestro Equipo</span>
                <h3 class="text-3xl font-bold text-school-navy mt-4">Conoce a Nuestro Personal</h3>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse ($teachers as $teacher)
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition border border-gray-100 overflow-hidden">
                    <div class="aspect-[4/3] bg-gradient-to-br from-school-navy to-school-dark flex items-center justify-center">
                        @if ($teacher->photo)
                        <img src="{{ $teacher->photo }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                        @else
                        <span class="text-6xl font-bold text-white/30">{{ substr($teacher->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="p-6">
                        <h4 class="font-bold text-school-navy text-lg">{{ $teacher->name }}</h4>
                        <p class="text-school-gold text-sm font-medium">{{ $teacher->position }}</p>
                        @if ($teacher->level)
                        <span class="inline-block mt-2 px-3 py-1 bg-school-light text-school-gray text-xs rounded-full">{{ $teacher->level }}</span>
                        @endif
                        @if ($teacher->bio)
                        <p class="text-school-gray text-sm mt-3 line-clamp-2">{{ $teacher->bio }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-school-gray">Próximamente conocerás a nuestro equipo.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- MODELO EDUCATIVO --}}
<section id="modelo-educativo" class="py-24 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Modelo Educativo</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestra Filosofía Educativa</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Un modelo pedagógico integral que prepara a los estudiantes para los desafíos del mañana.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mb-20">
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-school-teal/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-xl font-bold text-school-navy mb-4">Estilo Educativo</h3>
                <p class="text-school-gray leading-relaxed">Nuestro estilo educativo se centra en el aprendizaje activo y significativo. Fomentamos la curiosidad natural, el pensamiento crítico y la creatividad a través de metodologías participativas que ponen al estudiante en el centro del proceso de aprendizaje.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-school-gold/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-school-navy mb-4">Metodología de Enseñanza</h3>
                <p class="text-school-gray leading-relaxed">Implementamos metodologías activas como el aprendizaje basado en proyectos (ABP), el aprendizaje cooperativo, el método Montessori en niveles iniciales, y la integración de tecnología educativa para potenciar el aprendizaje.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-school-teal/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-school-navy mb-4">Competencias del Siglo XXI</h3>
                <p class="text-school-gray leading-relaxed">Desarrollamos las habilidades esenciales para el futuro: pensamiento crítico, creatividad, colaboración, comunicación, alfabetización digital, inteligencia emocional y conciencia global. Preparamos estudiantes para un mundo en constante cambio.</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-10 md:p-16 shadow-sm">
            <h3 class="text-2xl font-bold text-school-navy text-center mb-10">Competencias que Desarrollamos</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-school-teal/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Pensamiento Crítico</h4>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-school-gold/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Creatividad</h4>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-school-teal/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Colaboración</h4>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-school-gold/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h4 class="font-semibold text-school-navy">Comunicación</h4>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- NIVELES EDUCATIVOS --}}
<section id="niveles" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Niveles Educativos</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestros Programas</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Ofrecemos una educación de calidad desde los primeros años hasta la formación primaria.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
            {{-- KINDER --}}
            <div class="group bg-school-light rounded-3xl p-8 md:p-10 hover:shadow-xl transition">
                <div class="w-20 h-20 bg-school-teal/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-2">Kinder</h3>
                <p class="text-school-teal font-medium mb-6">Edades: 3 a 5 años</p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-teal flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Aprendizaje basado en el juego y la exploración</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-teal flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Desarrollo socioemocional y psicomotriz</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-teal flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Inmersión temprana en inglés</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-teal flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Grupos reducidos con atención personalizada</span>
                    </li>
                </ul>
                <a href="#admisiones" class="inline-flex items-center gap-2 text-school-teal font-semibold hover:gap-3 transition">
                    Solicitar información
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- PRIMARIA --}}
            <div class="group bg-school-light rounded-3xl p-8 md:p-10 hover:shadow-xl transition">
                <div class="w-20 h-20 bg-school-gold/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-2">Primaria</h3>
                <p class="text-school-gold font-medium mb-6">Edades: 6 a 11 años</p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-gold flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Plan de estudios integral y actualizado</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-gold flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Aprendizaje basado en proyectos interdisciplinarios</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-gold flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Programa bilingüe con certificación internacional</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-school-gold flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-school-gray">Laboratorio de ciencias, tecnología y robótica</span>
                    </li>
                </ul>
                <a href="#admisiones" class="inline-flex items-center gap-2 text-school-gold font-semibold hover:gap-3 transition">
                    Solicitar información
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- INSTALACIONES --}}
<section id="instalaciones" class="py-24 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Instalaciones</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestras Instalaciones</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Espacios diseñados para inspirar el aprendizaje y el desarrollo integral.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
                <div class="aspect-[4/3] bg-gradient-to-br from-school-teal/80 to-school-teal/30 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-school-navy">Kinder</h3>
                    <p class="text-school-gray text-sm mt-2">Aulas especialmente diseñadas para los más pequeños, con mobiliario a su medida, áreas de juego sensorial y espacios seguros y acogedores.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
                <div class="aspect-[4/3] bg-gradient-to-br from-school-gold/80 to-school-gold/30 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-school-navy">Primaria</h3>
                    <p class="text-school-gray text-sm mt-2">Aulas inteligentes equipadas con tecnología interactiva, laboratorio de ciencias, sala de cómputo y espacios flexibles de aprendizaje.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
                <div class="aspect-[4/3] bg-gradient-to-br from-school-teal/80 to-school-teal/30 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-school-navy">Comedor</h3>
                    <p class="text-school-gray text-sm mt-2">Comedor amplio y luminoso con menús nutritivos preparados por nutriólogos. Promovemos hábitos alimenticios saludables.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
                <div class="aspect-[4/3] bg-gradient-to-br from-school-gold/80 to-school-gold/30 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-school-navy">Usos Múltiples</h3>
                    <p class="text-school-gray text-sm mt-2">Salón de usos múltiples con capacidad para 200 personas, ideal para eventos, obras de teatro, asambleas y actividades culturales.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
                <div class="aspect-[4/3] bg-gradient-to-br from-school-teal/80 to-school-teal/30 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-school-navy">Área Deportiva</h3>
                    <p class="text-school-gray text-sm mt-2">Cancha multiusos techada, área de juegos infantiles y espacios verdes para educación física y actividades deportivas.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
                <div class="aspect-[4/3] bg-gradient-to-br from-school-gold/80 to-school-gold/30 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-school-navy">Biblioteca</h3>
                    <p class="text-school-gray text-sm mt-2">Biblioteca infantil y juvenil con más de 5,000 volúmenes, sala de lectura y área digital para investigación.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BOLSA DE TRABAJO --}}
<section id="bolsa-trabajo" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Bolsa de Trabajo</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Únete a Nuestro Equipo</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Forma parte de una institución educativa comprometida con la excelencia y la innovación.</p>
        </div>

        @if ($jobs->count() > 0)
        <div class="max-w-3xl mx-auto space-y-6">
            @foreach ($jobs as $job)
            <div class="bg-school-light rounded-2xl p-6 md:p-8 hover:shadow-lg transition border border-gray-100" x-data="{ open: false }">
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
                    <div class="mt-6">
                        <a href="#contacto" class="inline-flex items-center gap-2 px-6 py-3 bg-school-navy text-white font-semibold rounded-xl hover:bg-school-dark transition">
                            Aplicar ahora
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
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

{{-- ADMISIONES --}}
<section id="admisiones" class="py-24 bg-school-navy">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Admisiones</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-white mt-4 mb-6">Proceso de Admisión</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">Te acompañamos en cada paso para formar parte de nuestra comunidad educativa.</p>
        </div>

        <div class="grid md:grid-cols-4 gap-8 mb-16">
            <div class="text-center">
                <div class="w-16 h-16 bg-school-gold/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-school-gold">1</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Solicitud</h3>
                <p class="text-white/60 text-sm">Completa el formulario de solicitud de admisión en línea o presencial.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-school-gold/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-school-gold">2</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Entrevista</h3>
                <p class="text-white/60 text-sm">Entrevista con los padres y evaluación diagnóstica del estudiante.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-school-gold/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-school-gold">3</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Documentación</h3>
                <p class="text-white/60 text-sm">Entrega de documentos requeridos y formalización de la inscripción.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-school-gold/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-school-gold">4</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">¡Bienvenido!</h3>
                <p class="text-white/60 text-sm">Integración al grupo y periodo de adaptación personalizado.</p>
            </div>
        </div>

        <div class="bg-white/10 rounded-3xl p-10 md:p-16 text-center backdrop-blur-sm">
            <h3 class="text-2xl font-bold text-white mb-4">¿Listo para comenzar esta aventura?</h3>
            <p class="text-white/60 mb-8 max-w-xl mx-auto">Contáctanos para más información sobre el proceso de admisión, costos y fechas importantes.</p>
            <a href="#contacto" class="inline-flex items-center gap-2 px-8 py-4 bg-school-gold text-school-navy font-semibold rounded-xl hover:bg-school-gold/90 transition shadow-lg shadow-school-gold/25">
                Solicitar Admisión
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- CONTACTO --}}
<section id="contacto" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Contacto</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Estamos para Ayudarte</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Ponte en contacto con nosotros. Resolveremos todas tus dudas.</p>
        </div>

        @if (session('success'))
        <div class="max-w-3xl mx-auto mb-8 p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-12 max-w-5xl mx-auto">
            <div>
                <form method="POST" action="{{ route('contacto') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-school-navy mb-2">Nombre completo *</label>
                        <input type="text" name="name" id="name" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-school-teal focus:ring-2 focus:ring-school-teal/20 transition outline-none"
                            placeholder="Tu nombre">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-school-navy mb-2">Correo electrónico *</label>
                            <input type="email" name="email" id="email" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-school-teal focus:ring-2 focus:ring-school-teal/20 transition outline-none"
                                placeholder="correo@ejemplo.com">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-school-navy mb-2">Teléfono</label>
                            <input type="tel" name="phone" id="phone"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-school-teal focus:ring-2 focus:ring-school-teal/20 transition outline-none"
                                placeholder="999 123 4567">
                        </div>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-school-navy mb-2">Mensaje *</label>
                        <textarea name="message" id="message" rows="5" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-school-teal focus:ring-2 focus:ring-school-teal/20 transition outline-none resize-none"
                            placeholder="Escribe tu mensaje aquí..."></textarea>
                    </div>
                    <button type="submit"
                        class="w-full sm:w-auto px-8 py-4 bg-school-navy text-white font-semibold rounded-xl hover:bg-school-dark transition shadow-lg">
                        Enviar mensaje
                    </button>
                </form>
            </div>

            <div class="space-y-8">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-school-teal/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Dirección</h4>
                        <p class="text-school-gray">Av. Principal 123, Col. Centro<br>Ciudad, CP 97000</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-school-gold/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Teléfono</h4>
                        <p class="text-school-gray">+52 999 123 4567<br>+52 999 765 4321</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-school-teal/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-school-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-school-navy">Correo Electrónico</h4>
                        <p class="text-school-gray">contacto@escuela.edu.mx<br>admisiones@escuela.edu.mx</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-school-gold/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-school-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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

{{-- REDES SOCIALES --}}
<section class="py-16 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-school-gold font-semibold text-sm uppercase tracking-widest">Síguenos</span>
        <h2 class="text-3xl font-bold text-school-navy mt-4 mb-8">Redes Sociales</h2>
        <p class="text-school-gray max-w-xl mx-auto mb-10">Mantente conectado con nuestra comunidad a través de nuestras redes sociales.</p>
        <div class="flex justify-center gap-6">
            <a href="#" class="w-16 h-16 bg-school-navy text-white rounded-2xl flex items-center justify-center hover:bg-school-gold hover:text-school-navy transition shadow-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" class="w-16 h-16 bg-school-navy text-white rounded-2xl flex items-center justify-center hover:bg-school-gold hover:text-school-navy transition shadow-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
            </a>
            <a href="#" class="w-16 h-16 bg-school-navy text-white rounded-2xl flex items-center justify-center hover:bg-school-gold hover:text-school-navy transition shadow-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102.144-6.784.144-8.883 0C5.282 16.736 5.017 15.622 5 12c.017-3.629.285-4.736 2.558-4.892 2.099-.144 6.782-.144 8.883 0C18.718 7.264 18.983 8.378 19 12c-.017 3.629-.285 4.736-2.559 4.892zM10 9.658l4.917 2.338L10 14.342V9.658z"/></svg>
            </a>
            <a href="#" class="w-16 h-16 bg-school-navy text-white rounded-2xl flex items-center justify-center hover:bg-school-gold hover:text-school-navy transition shadow-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
            </a>
        </div>
    </div>
</section>
@endsection
