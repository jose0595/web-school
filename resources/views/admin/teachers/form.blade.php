@extends('layouts.admin')

@section('title', isset($teacher) ? 'Editar Maestro' : 'Nuevo Maestro')

@section('content')
<div class="max-w-2xl">
    <form action="{{ isset($teacher) ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-10 space-y-6 hover:shadow-lg transition-all duration-300"
          data-validate>
        @csrf
        @if (isset($teacher))
        @method('PUT')
        @endif

        <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
            <div class="w-12 h-12 bg-gradient-to-br from-school-blue to-school-navy rounded-2xl flex items-center justify-center shadow-sm">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-school-navy">{{ isset($teacher) ? 'Editar Maestro' : 'Nuevo Maestro' }}</h3>
                <p class="text-sm text-school-gray">{{ isset($teacher) ? 'Actualiza los datos del docente.' : 'Registra un nuevo docente en el sistema.' }}</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="group">
                <label for="name" class="block text-sm font-semibold text-school-navy mb-2">Nombre *</label>
                <div class="relative">
                    <input type="text" name="name" id="name" required value="{{ old('name', $teacher->name ?? '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                        placeholder="Nombre completo">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="position" class="block text-sm font-semibold text-school-navy mb-2">Posición *</label>
                <div class="relative">
                    <input type="text" name="position" id="position" required value="{{ old('position', $teacher->position ?? '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                        placeholder="Director, Maestro de...">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                @error('position') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="group">
            <label for="bio" class="block text-sm font-semibold text-school-navy mb-2">Biografía</label>
            <div class="relative">
                <textarea name="bio" id="bio" rows="4"
                    class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('bio', $teacher->bio ?? '') }}</textarea>
                <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </div>
            @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="group">
                <label for="email" class="block text-sm font-semibold text-school-navy mb-2">Email</label>
                <div class="relative">
                    <input type="email" name="email" id="email" value="{{ old('email', $teacher->email ?? '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                        placeholder="correo@ejemplo.com">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="level" class="block text-sm font-semibold text-school-navy mb-2">Nivel</label>
                <div class="relative">
                    <select name="level" id="level"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none">
                        <option value="">Seleccionar...</option>
                        <option value="Kinder" {{ old('level', $teacher->level ?? '') == 'Kinder' ? 'selected' : '' }}>Kinder</option>
                        <option value="Primaria" {{ old('level', $teacher->level ?? '') == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                        <option value="Ambos" {{ old('level', $teacher->level ?? '') == 'Ambos' ? 'selected' : '' }}>Ambos</option>
                    </select>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="group">
                <label for="photo" class="block text-sm font-semibold text-school-navy mb-2">URL de Foto</label>
                <div class="relative">
                    <input type="url" name="photo" id="photo" value="{{ old('photo', $teacher->photo ?? '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                        placeholder="https://...">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="order" class="block text-sm font-semibold text-school-navy mb-2">Orden</label>
                <div class="relative">
                    <input type="number" name="order" id="order" value="{{ old('order', $teacher->order ?? 0) }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        @if (isset($teacher))
        <label class="flex items-center gap-3 p-4 bg-school-light rounded-xl cursor-pointer hover:bg-school-light/80 transition">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }}
                class="w-5 h-5 rounded border-gray-300 text-school-blue focus:ring-school-blue">
            <span class="text-sm font-medium text-school-navy">Docente activo</span>
        </label>
        @endif

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($teacher) ? 'Actualizar' : 'Guardar' }}
            </button>
            <a href="{{ route('admin.teachers.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-school-light">Cancelar</a>
        </div>
    </form>
</div>
@endsection
