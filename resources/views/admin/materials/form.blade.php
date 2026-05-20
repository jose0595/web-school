@extends('layouts.admin')

@section('title', isset($material) ? 'Editar Material' : 'Subir Material')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ isset($material) ? route('admin.materials.update', $material) : route('admin.materials.store') }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
          data-validate>
        @csrf
        @if (isset($material))
        @method('PUT')
        @endif

        <div class="bg-gradient-to-r from-school-blue to-school-navy px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">{{ isset($material) ? 'Editar Material' : 'Subir Material' }}</h3>
                    <p class="text-sm text-white/70">{{ isset($material) ? 'Actualiza el material educativo.' : 'Sube un nuevo material educativo para los alumnos.' }}</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Información del Material</h4>
                </div>
                <div class="group mb-5">
                    <label for="title" class="block text-sm font-semibold text-school-navy mb-1.5">Título <span class="text-red-400">*</span></label>
                    <div class="relative">
                        <input type="text" name="title" id="title" required value="{{ old('title', $material->title ?? '') }}"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                            placeholder="Guía de estudio, Presentación...">
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/></svg>
                    </div>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="group">
                    <label for="description" class="block text-sm font-semibold text-school-navy mb-1.5">Descripción</label>
                    <div class="relative">
                        <textarea name="description" id="description" rows="2"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('description', $material->description ?? '') }}</textarea>
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    </div>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            @php
                $materialSubjects = ['Matemáticas', 'Español / Lengua y Literatura', 'Inglés', 'Ciencias Naturales', 'Historia / Ciencias Sociales', 'Geografía', 'Artes / Educación Artística', 'Educación Física', 'Música', 'Formación Cívica y Ética', 'Computación / Tecnología', 'General'];
            @endphp
            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-green/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Clasificación</h4>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="group">
                        <label for="subject" class="block text-sm font-semibold text-school-navy mb-1.5">Materia</label>
                        <div class="relative">
                            <select name="subject" id="subject"
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Todas las materias</option>
                                @foreach ($materialSubjects as $subj)
                                <option value="{{ $subj }}" {{ old('subject', $material->subject ?? '') == $subj ? 'selected' : '' }}>{{ $subj }}</option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label for="level" class="block text-sm font-semibold text-school-navy mb-1.5">Nivel</label>
                        <div class="relative">
                            <select name="level" id="level"
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Todos los niveles</option>
                                <option value="Kinder" {{ old('level', $material->level ?? '') == 'Kinder' ? 'selected' : '' }}>Kinder</option>
                                <option value="Primaria" {{ old('level', $material->level ?? '') == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                                <option value="Ambos" {{ old('level', $material->level ?? '') == 'Ambos' ? 'selected' : '' }}>Ambos</option>
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-orange/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Archivo</h4>
                </div>
                <div class="group">
                    <label for="file" class="block text-sm font-semibold text-school-navy mb-1.5">
                        Archivo
                        @if(isset($material))
                        <span class="text-school-gray font-normal">(dejar vacío para mantener el actual)</span>
                        @endif
                    </label>
                    <div class="relative">
                        <input type="file" name="file" id="file"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-school-blue file:text-white hover:file:bg-school-navy cursor-pointer"
                            accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.jpg,.jpeg,.png">
                    </div>
                    @if (isset($material) && $material->file_path)
                    <div class="mt-2 flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-school-gray">Archivo actual:</span>
                        <a href="{{ Storage::url($material->file_path) }}" target="_blank" class="text-school-blue hover:underline font-medium">{{ basename($material->file_path) }}</a>
                    </div>
                    @endif
                    @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <label class="flex items-center gap-3 p-4 bg-school-light rounded-xl cursor-pointer hover:bg-school-light/80 transition border border-gray-100">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $material->is_active ?? true) ? 'checked' : '' }}
                    class="w-5 h-5 rounded border-gray-300 text-school-blue focus:ring-school-blue">
                <div>
                    <span class="text-sm font-medium text-school-navy">Material activo</span>
                    <p class="text-xs text-school-gray">Los materiales inactivos no serán visibles para los alumnos.</p>
                </div>
            </label>

        </div>

        <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center gap-4">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($material) ? 'Actualizar Material' : 'Subir Material' }}
            </button>
            <a href="{{ route('admin.materials.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-white border border-transparent hover:border-gray-200">Cancelar</a>
        </div>
    </form>
</div>
@endsection