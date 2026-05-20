@extends('layouts.admin')

@section('title', isset($grade) ? 'Editar Calificación' : 'Nueva Calificación')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ isset($grade) ? route('admin.grades.update', $grade) : route('admin.grades.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
          data-validate>
        @csrf
        @if (isset($grade))
        @method('PUT')
        @endif

        <div class="bg-gradient-to-r from-school-blue to-school-navy px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">{{ isset($grade) ? 'Editar Calificación' : 'Nueva Calificación' }}</h3>
                    <p class="text-sm text-white/70">{{ isset($grade) ? 'Actualiza la calificación registrada.' : 'Registra una nueva calificación para un alumno.' }}</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Alumno y Calificación</h4>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="group">
                        <label for="student_id" class="block text-sm font-semibold text-school-navy mb-1.5">Alumno <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <select name="student_id" id="student_id" required
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Seleccionar alumno...</option>
                                @foreach ($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $grade->student_id ?? '') == $student->id ? 'selected' : '' }}>{{ $student->name }} <span class="text-school-gray">({{ $student->level }})</span></option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('student_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="group_id" class="block text-sm font-semibold text-school-navy mb-1.5">Grupo</label>
                        <div class="relative">
                            <select name="group_id" id="group_id"
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Sin grupo</option>
                                @foreach ($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id', $grade->group_id ?? '') == $group->id ? 'selected' : '' }}>{{ $group->name }} ({{ $group->level }}) - {{ $group->teacher->name ?? '—' }}</option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('group_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="grade" class="block text-sm font-semibold text-school-navy mb-1.5">Calificación <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <input type="number" name="grade" id="grade" step="0.01" min="0" max="100" required value="{{ old('grade', $grade->grade ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="0 - 100">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-school-gray/50 pointer-events-none">/ 100</span>
                        </div>
                        @error('grade') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            @php
                $subjects = ['Matemáticas', 'Español / Lengua y Literatura', 'Inglés', 'Ciencias Naturales', 'Historia / Ciencias Sociales', 'Geografía', 'Artes / Educación Artística', 'Educación Física', 'Música', 'Formación Cívica y Ética', 'Computación / Tecnología'];
                $periods = ['1er Bimestre', '2do Bimestre', '3er Bimestre', '4to Bimestre', '5to Bimestre', '1er Trimestre', '2do Trimestre', '3er Trimestre', '1er Semestre', '2do Semestre', 'Final'];
                $academicYears = ['2024-2025', '2025-2026', '2026-2027'];
            @endphp

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-green/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Materia y Periodo</h4>
                </div>
                <div class="grid sm:grid-cols-3 gap-5">
                    <div class="group">
                        <label for="subject" class="block text-sm font-semibold text-school-navy mb-1.5">Materia <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <select name="subject" id="subject" required
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Seleccionar materia...</option>
                                @foreach ($subjects as $subj)
                                <option value="{{ $subj }}" {{ old('subject', $grade->subject ?? '') == $subj ? 'selected' : '' }}>{{ $subj }}</option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="period" class="block text-sm font-semibold text-school-navy mb-1.5">Periodo <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <select name="period" id="period" required
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Seleccionar periodo...</option>
                                @foreach ($periods as $per)
                                <option value="{{ $per }}" {{ old('period', $grade->period ?? '') == $per ? 'selected' : '' }}>{{ $per }}</option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('period') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="academic_year" class="block text-sm font-semibold text-school-navy mb-1.5">Año Académico <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <select name="academic_year" id="academic_year" required
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Seleccionar año...</option>
                                @foreach ($academicYears as $year)
                                <option value="{{ $year }}" {{ old('academic_year', $grade->academic_year ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('academic_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-orange/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Notas (opcional)</h4>
                </div>
                <div class="group">
                    <div class="relative">
                        <textarea name="notes" id="notes" rows="3"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('notes', $grade->notes ?? '') }}</textarea>
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

        </div>

        <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center gap-4">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($grade) ? 'Actualizar Calificación' : 'Guardar Calificación' }}
            </button>
            <a href="{{ route('admin.grades.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-white border border-transparent hover:border-gray-200">Cancelar</a>
        </div>
    </form>
</div>
@endsection