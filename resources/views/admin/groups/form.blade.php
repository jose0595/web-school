@extends('layouts.admin')

@section('title', isset($group) ? 'Editar Grupo' : 'Nuevo Grupo')

@section('content')
<div class="max-w-2xl">
    <form action="{{ isset($group) ? route('admin.groups.update', $group) : route('admin.groups.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-10 space-y-6 hover:shadow-lg transition-all duration-300"
          data-validate>
        @csrf
        @if (isset($group))
        @method('PUT')
        @endif

        <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
            <div class="w-12 h-12 bg-gradient-to-br from-school-orange to-school-brown rounded-2xl flex items-center justify-center shadow-sm">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-school-navy">{{ isset($group) ? 'Editar Grupo' : 'Nuevo Grupo' }}</h3>
                <p class="text-sm text-school-gray">{{ isset($group) ? 'Actualiza los datos del grupo.' : 'Registra un nuevo grupo escolar.' }}</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="group">
                <label for="name" class="block text-sm font-semibold text-school-navy mb-2">Nombre *</label>
                <div class="relative">
                    <input type="text" name="name" id="name" required value="{{ old('name', $group->name ?? '') }}"
                        class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none bg-school-light/50"
                        placeholder="Ej: Grupo A - Kinder">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="level" class="block text-sm font-semibold text-school-navy mb-2">Nivel *</label>
                <div class="relative">
                    <select name="level" id="level" required
                        class="w-full pl-10 pr-10 py-3.5 rounded-xl border border-gray-200 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                        <option value="">Seleccionar...</option>
                        <option value="Kinder" {{ old('level', $group->level ?? '') == 'Kinder' ? 'selected' : '' }}>Kinder</option>
                        <option value="Primaria" {{ old('level', $group->level ?? '') == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                    </select>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="group">
                <label for="teacher_id" class="block text-sm font-semibold text-school-navy mb-2">Maestro *</label>
                <div class="relative">
                    <select name="teacher_id" id="teacher_id" required
                        class="w-full pl-10 pr-10 py-3.5 rounded-xl border border-gray-200 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                        <option value="">Seleccionar maestro...</option>
                        @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ old('teacher_id', $group->teacher_id ?? '') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }} @if($teacher->level)({{ $teacher->level }})@endif</option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                @error('teacher_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="group">
                <label for="academic_year" class="block text-sm font-semibold text-school-navy mb-2">Año Académico *</label>
                <div class="relative">
                    <select name="academic_year" id="academic_year" required
                        class="w-full pl-10 pr-10 py-3.5 rounded-xl border border-gray-200 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                        <option value="">Seleccionar año...</option>
                        @php $years = ['2024-2025', '2025-2026', '2026-2027']; @endphp
                        @foreach ($years as $year)
                        <option value="{{ $year }}" {{ old('academic_year', $group->academic_year ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                @error('academic_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        @if (isset($group))
        <label class="flex items-center gap-3 p-4 bg-school-light rounded-xl cursor-pointer hover:bg-school-light/80 transition">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $group->is_active) ? 'checked' : '' }}
                class="w-5 h-5 rounded border-gray-300 text-school-orange focus:ring-school-orange">
            <span class="text-sm font-medium text-school-navy">Grupo activo</span>
        </label>
        @endif

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-orange to-school-brown text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($group) ? 'Actualizar' : 'Guardar' }}
            </button>
            <a href="{{ route('admin.groups.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-school-light">Cancelar</a>
        </div>
    </form>
</div>
@endsection
