<nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100/50" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-12 h-12 bg-gradient-to-br from-school-blue to-school-light-blue rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all group-hover:-translate-y-0.5 duration-300">
                    <span class="text-white font-bold text-xl">E</span>
                </div>
                <div>
                    <span class="text-xl font-bold text-school-navy block leading-tight">Escuela</span>
                    <span class="text-xs text-school-orange font-medium">Formando el Futuro</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('about') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('about') ? 'text-school-blue bg-school-light' : '' }}">Conócenos</a>
                <a href="{{ route('educational-model') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('educational-model') ? 'text-school-blue bg-school-light' : '' }}">Modelo Educativo</a>
                <a href="{{ route('levels') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('levels') ? 'text-school-blue bg-school-light' : '' }}">Niveles</a>
                <a href="{{ route('facilities') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('facilities') ? 'text-school-blue bg-school-light' : '' }}">Instalaciones</a>
                <a href="{{ route('jobs') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('jobs') ? 'text-school-blue bg-school-light' : '' }}">Bolsa de Trabajo</a>
                <a href="{{ route('admissions') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('admissions') ? 'text-school-blue bg-school-light' : '' }}">Admisiones</a>
                <a href="{{ route('contact') }}" class="px-4 py-2 text-sm font-medium text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition-all {{ request()->routeIs('contact') ? 'text-school-blue bg-school-light' : '' }}">Contacto</a>
            </div>

            <button @click="open = !open" class="lg:hidden p-2 rounded-lg hover:bg-school-light transition">
                <svg class="w-6 h-6 text-school-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" @click.outside="open = false" x-cloak class="lg:hidden bg-white border-t shadow-lg">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('about') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Conócenos</a>
            <a href="{{ route('educational-model') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Modelo Educativo</a>
            <a href="{{ route('levels') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Niveles</a>
            <a href="{{ route('facilities') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Instalaciones</a>
            <a href="{{ route('jobs') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Bolsa de Trabajo</a>
            <a href="{{ route('admissions') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Admisiones</a>
            <a href="{{ route('contact') }}" @click="open = false" class="block px-4 py-3 text-school-gray hover:text-school-blue hover:bg-school-light rounded-lg transition">Contacto</a>
        </div>
    </div>
</nav>
