@extends('layouts.app')

@section('title', 'Instalaciones - Escuela')

@section('content')
<section class="pt-32 pb-24 bg-school-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-school-blue font-semibold text-sm uppercase tracking-widest">Instalaciones</span>
            <h2 class="text-4xl sm:text-5xl font-bold text-school-navy mt-4 mb-6">Nuestras Instalaciones</h2>
            <p class="text-school-gray max-w-2xl mx-auto text-lg">Espacios diseñados para inspirar el aprendizaje y el desarrollo integral.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-school-light">
                    <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=600&h=450&fit=crop" alt="Kinder - Aulas" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-school-light-blue"></div>
                        <h3 class="text-xl font-bold text-school-navy">Kinder</h3>
                    </div>
                    <p class="text-school-gray text-sm leading-relaxed">Aulas especialmente diseñadas para los más pequeños, con mobiliario a su medida, áreas de juego sensorial y espacios seguros y acogedores.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-school-light">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&h=450&fit=crop" alt="Primaria - Aulas" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-school-orange"></div>
                        <h3 class="text-xl font-bold text-school-navy">Primaria</h3>
                    </div>
                    <p class="text-school-gray text-sm leading-relaxed">Aulas inteligentes equipadas con tecnología interactiva, laboratorio de ciencias, sala de cómputo y espacios flexibles de aprendizaje.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-school-light">
                    <img src="https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=600&h=450&fit=crop" alt="Comedor" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-school-green"></div>
                        <h3 class="text-xl font-bold text-school-navy">Comedor</h3>
                    </div>
                    <p class="text-school-gray text-sm leading-relaxed">Comedor amplio y luminoso con menús nutritivos preparados por nutriólogos. Promovemos hábitos alimenticios saludables.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-school-light">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&h=450&fit=crop" alt="Usos Múltiples" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-school-blue"></div>
                        <h3 class="text-xl font-bold text-school-navy">Usos Múltiples</h3>
                    </div>
                    <p class="text-school-gray text-sm leading-relaxed">Salón de usos múltiples con capacidad para 200 personas, ideal para eventos, obras de teatro, asambleas y actividades culturales.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-school-light">
                    <img src="https://images.unsplash.com/photo-1576610616656-d3aa5d1f4534?w=600&h=450&fit=crop" alt="Área Deportiva" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-school-green"></div>
                        <h3 class="text-xl font-bold text-school-navy">Área Deportiva</h3>
                    </div>
                    <p class="text-school-gray text-sm leading-relaxed">Cancha multiusos techada, área de juegos infantiles y espacios verdes para educación física y actividades deportivas.</p>
                </div>
            </div>

            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all hover:-translate-y-2 duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-school-light">
                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600&h=450&fit=crop" alt="Biblioteca" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-school-orange"></div>
                        <h3 class="text-xl font-bold text-school-navy">Biblioteca</h3>
                    </div>
                    <p class="text-school-gray text-sm leading-relaxed">Biblioteca infantil y juvenil con más de 5,000 volúmenes, sala de lectura y área digital para investigación.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
