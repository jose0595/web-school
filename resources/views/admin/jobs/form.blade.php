@extends('layouts.admin')

@section('title', isset($job) ? 'Editar Vacante' : 'Nueva Vacante')

@section('content')
<div class="max-w-2xl">
    <form action="{{ isset($job) ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-10 space-y-6 hover:shadow-lg transition-all duration-300"
          data-validate>
        @csrf
        @if (isset($job))
        @method('PUT')
        @endif

        <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
            <div class="w-12 h-12 bg-gradient-to-br from-school-orange to-orange-500 rounded-2xl flex items-center justify-center shadow-sm">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-school-navy">{{ isset($job) ? 'Editar Vacante' : 'Nueva Vacante' }}</h3>
                <p class="text-sm text-school-gray">{{ isset($job) ? 'Actualiza los datos de la vacante.' : 'Publica una nueva vacante de trabajo.' }}</p>
            </div>
        </div>

        <div class="group">
            <label for="title" class="block text-sm font-semibold text-school-navy mb-2">Título *</label>
            <div class="relative">
                <input type="text" name="title" id="title" required value="{{ old('title', $job->title ?? '') }}"
                    class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                    placeholder="Maestro de...">
                <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="group">
            <label for="description" class="block text-sm font-semibold text-school-navy mb-2">Descripción *</label>
            <div class="relative">
                <textarea name="description" id="description" rows="6" required
                    class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('description', $job->description ?? '') }}</textarea>
                <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </div>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="group">
            <label for="requirements" class="block text-sm font-semibold text-school-navy mb-2">Requisitos</label>
            <div class="relative">
                <textarea name="requirements" id="requirements" rows="4"
                    class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('requirements', $job->requirements ?? '') }}</textarea>
                <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            @error('requirements') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-3 gap-6">
            <div class="group">
                <label for="type" class="block text-sm font-semibold text-school-navy mb-2">Tipo *</label>
                <div class="relative">
                    <select name="type" id="type" required
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none">
                        <option value="Tiempo completo" {{ old('type', $job->type ?? '') == 'Tiempo completo' ? 'selected' : '' }}>Tiempo completo</option>
                        <option value="Medio tiempo" {{ old('type', $job->type ?? '') == 'Medio tiempo' ? 'selected' : '' }}>Medio tiempo</option>
                        <option value="Por horas" {{ old('type', $job->type ?? '') == 'Por horas' ? 'selected' : '' }}>Por horas</option>
                        <option value="Prácticas" {{ old('type', $job->type ?? '') == 'Prácticas' ? 'selected' : '' }}>Prácticas</option>
                    </select>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="location" class="block text-sm font-semibold text-school-navy mb-2">Ubicación</label>
                <div class="relative">
                    <input type="text" name="location" id="location" value="{{ old('location', $job->location ?? '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                </div>
                @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="closing_date" class="block text-sm font-semibold text-school-navy mb-2">Fecha de cierre</label>
                <div class="relative">
                    <input type="date" name="closing_date" id="closing_date" value="{{ old('closing_date', isset($job) && $job->closing_date ? $job->closing_date->format('Y-m-d') : '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                @error('closing_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        @if (isset($job))
        <label class="flex items-center gap-3 p-4 bg-school-light rounded-xl cursor-pointer hover:bg-school-light/80 transition">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $job->is_active) ? 'checked' : '' }}
                class="w-5 h-5 rounded border-gray-300 text-school-blue focus:ring-school-blue">
            <span class="text-sm font-medium text-school-navy">Vacante activa</span>
        </label>
        @endif

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($job) ? 'Actualizar' : 'Publicar' }}
            </button>
            <a href="{{ route('admin.jobs.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-school-light">Cancelar</a>
        </div>
    </form>
</div>
@endsection
