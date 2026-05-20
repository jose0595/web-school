@extends('layouts.app')

@section('title', 'Conócenos - Escuela')

@section('content')
<section class="pt-32 pb-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Conócenos</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestra Escuela</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Somos una institución comprometida con la formación integral de nuestros estudiantes.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-20">
            <div class="group relative bg-school-light rounded-2xl p-8 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="absolute top-0 left-0 w-full h-1 bg-school-light-blue rounded-t-2xl"></div>
                <div class="w-14 h-14 bg-school-light-blue/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-4">Misión</h3>
                <p class="text-school-gray leading-relaxed">Formar estudiantes con pensamiento crítico, creativo y ético, preparados para enfrentar los retos del siglo XXI mediante una educación integral que combina excelencia académica, formación en valores y desarrollo socioemocional.</p>
            </div>
            <div class="group relative bg-school-light rounded-2xl p-8 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="absolute top-0 left-0 w-full h-1 bg-school-orange rounded-t-2xl"></div>
                <div class="w-14 h-14 bg-school-orange/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-school-navy mb-4">Visión</h3>
                <p class="text-school-gray leading-relaxed">Ser reconocidos como la institución educativa líder en la región, destacando por nuestro modelo pedagógico innovador, nuestra comunidad inclusiva y nuestra contribución al desarrollo sostenible de la sociedad.</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-school-blue to-school-navy rounded-3xl p-10 md:p-16 mb-20 shadow-xl">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-school-green font-semibold text-sm uppercase tracking-widest">Quiénes Somos</span>
                    <h3 class="text-3xl font-bold text-white mt-4 mb-6">Más de 25 años educando con excelencia</h3>
                    <div class="space-y-4 text-white/70">
                        <p>Fundada en 1998, nuestra escuela nació de la visión de un grupo de educadores apasionados por transformar la educación tradicional en una experiencia significativa y humana.</p>
                        <p>Hoy, somos una comunidad de más de 500 estudiantes, 40 maestros y personal administrativo comprometido con la formación de ciudadanos globales, conscientes y competentes.</p>
                        <p>Nuestro enfoque pedagógico combina las mejores prácticas educativas internacionales con un profundo respeto por nuestra cultura y valores locales.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm hover:bg-white/20 transition-all">
                        <div class="text-3xl font-bold text-school-green">500+</div>
                        <div class="text-sm text-white/60 mt-1">Alumnos</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm hover:bg-white/20 transition-all">
                        <div class="text-3xl font-bold text-school-orange">40+</div>
                        <div class="text-sm text-white/60 mt-1">Maestros</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm hover:bg-white/20 transition-all">
                        <div class="text-3xl font-bold text-school-light-blue">2</div>
                        <div class="text-sm text-white/60 mt-1">Niveles</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm hover:bg-white/20 transition-all">
                        <div class="text-3xl font-bold text-school-green">25+</div>
                        <div class="text-sm text-white/60 mt-1">Años</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="personal">
            <div class="text-center mb-12">
                <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Nuestro Equipo</span>
                <h3 class="text-3xl font-bold text-school-navy mt-4">Conoce a Nuestro Personal</h3>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse ($teachers as $teacher)
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all hover:-translate-y-2 duration-300 border border-gray-100 overflow-hidden">
                    <div class="aspect-[4/3] bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center">
                        @if ($teacher->photo)
                        <img src="{{ $teacher->photo }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                        @else
                        <span class="text-6xl font-bold text-white/30">{{ substr($teacher->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="p-6">
                        <h4 class="font-bold text-school-navy text-lg">{{ $teacher->name }}</h4>
                        <p class="text-school-orange text-sm font-medium">{{ $teacher->position }}</p>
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
@endsection
