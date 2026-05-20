@extends('layouts.admin')

@section('title', isset($student) ? 'Editar Alumno' : 'Nuevo Alumno')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ isset($student) ? route('admin.students.update', $student) : route('admin.students.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
          data-validate>
        @csrf
        @if (isset($student))
        @method('PUT')
        @endif

        <div class="bg-gradient-to-r from-school-blue to-school-navy px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">{{ isset($student) ? 'Editar Alumno' : 'Nuevo Alumno' }}</h3>
                    <p class="text-sm text-white/70">{{ isset($student) ? 'Actualiza los datos del alumno en el sistema.' : 'Registra un nuevo alumno en el sistema escolar.' }}</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Información Personal</h4>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="group">
                        <label for="name" class="block text-sm font-semibold text-school-navy mb-1.5">Nombre completo <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <input type="text" name="name" id="name" required value="{{ old('name', $student->name ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="Nombre completo">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="level" class="block text-sm font-semibold text-school-navy mb-1.5">Nivel <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <select name="level" id="level" required
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="Kinder" {{ old('level', $student->level ?? '') == 'Kinder' ? 'selected' : '' }}>Kinder</option>
                                <option value="Primaria" {{ old('level', $student->level ?? '') == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="group_id" class="block text-sm font-semibold text-school-navy mb-1.5">Grupo</label>
                        <div class="relative">
                            <select name="group_id" id="group_id"
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Sin grupo</option>
                                @foreach ($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id', $student->group_id ?? '') == $group->id ? 'selected' : '' }}>{{ $group->name }} ({{ $group->level }}) - {{ $group->teacher->name ?? '—' }}</option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('group_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="birth_date" class="block text-sm font-semibold text-school-navy mb-1.5">Fecha de Nacimiento</label>
                        <div class="relative">
                            <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', isset($student) && $student->birth_date ? $student->birth_date->format('Y-m-d') : '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @error('birth_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="email" class="block text-sm font-semibold text-school-navy mb-1.5">Correo Electrónico</label>
                        <div class="relative">
                            <input type="email" name="email" id="email" value="{{ old('email', $student->email ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="correo@ejemplo.com">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-green/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Información del Tutor</h4>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="group">
                        <label for="guardian_name" class="block text-sm font-semibold text-school-navy mb-1.5">Nombre del Tutor</label>
                        <div class="relative">
                            <input type="text" name="guardian_name" id="guardian_name" value="{{ old('guardian_name', $student->guardian_name ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="Nombre del padre o madre">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        @error('guardian_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="guardian_phone" class="block text-sm font-semibold text-school-navy mb-1.5">Teléfono del Tutor</label>
                        <div class="relative">
                            <input type="text" name="guardian_phone" id="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="+52 555 123 4567">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        @error('guardian_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-orange/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Detalles de Inscripción</h4>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="group">
                        <label for="phone" class="block text-sm font-semibold text-school-navy mb-1.5">Teléfono del Alumno</label>
                        <div class="relative">
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $student->phone ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="+52 555 123 4567">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="enrollment_date" class="block text-sm font-semibold text-school-navy mb-1.5">Fecha de Inscripción</label>
                        <div class="relative">
                            <input type="date" name="enrollment_date" id="enrollment_date" value="{{ old('enrollment_date', isset($student) && $student->enrollment_date ? $student->enrollment_date->format('Y-m-d') : '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        @error('enrollment_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="status" class="block text-sm font-semibold text-school-navy mb-1.5">Estado <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <select name="status" id="status" required
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="active" {{ old('status', $student->status ?? '') == 'active' ? 'selected' : '' }}>Activo</option>
                                <option value="inactive" {{ old('status', $student->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                                <option value="graduated" {{ old('status', $student->status ?? '') == 'graduated' ? 'selected' : '' }}>Graduado</option>
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-light-blue/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Dirección y Notas</h4>
                </div>
                <div class="space-y-5">
                    <div class="group">
                        <label for="address" class="block text-sm font-semibold text-school-navy mb-1.5">Dirección</label>
                        <div class="relative">
                            <textarea name="address" id="address" rows="2"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('address', $student->address ?? '') }}</textarea>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="notes" class="block text-sm font-semibold text-school-navy mb-1.5">Notas</label>
                        <div class="relative">
                            <textarea name="notes" id="notes" rows="2"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('notes', $student->notes ?? '') }}</textarea>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

        </div>

        <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center gap-4">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($student) ? 'Actualizar Alumno' : 'Guardar Alumno' }}
            </button>
            <a href="{{ route('admin.students.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-white border border-transparent hover:border-gray-200">Cancelar</a>
        </div>
    </form>
</div>
@endsection