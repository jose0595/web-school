@extends('layouts.admin')

@section('title', isset($rubric) ? 'Editar Rúbrica' : 'Nueva Rúbrica')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ isset($rubric) ? route('admin.rubrics.update', $rubric) : route('admin.rubrics.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
          data-validate
          x-data="rubricBuilder()">
        @csrf
        @if (isset($rubric))
        @method('PUT')
        @endif

        <div class="bg-gradient-to-r from-school-blue to-school-navy px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">{{ isset($rubric) ? 'Editar Rúbrica' : 'Nueva Rúbrica' }}</h3>
                    <p class="text-sm text-white/70">{{ isset($rubric) ? 'Actualiza la rúbrica de evaluación.' : 'Crea una nueva rúbrica de evaluación con criterios personalizados.' }}</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">

            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-school-navy">Información General</h4>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="group">
                        <label for="name" class="block text-sm font-semibold text-school-navy mb-1.5">Nombre <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <input type="text" name="name" id="name" required value="{{ old('name', $rubric->name ?? '') }}"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                                placeholder="Exposición Oral, Trabajo Escrito...">
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        </div>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    @php
                        $rubricSubjects = ['Matemáticas', 'Español / Lengua y Literatura', 'Inglés', 'Ciencias Naturales', 'Historia / Ciencias Sociales', 'Geografía', 'Artes / Educación Artística', 'Educación Física', 'Música', 'Formación Cívica y Ética', 'Computación / Tecnología'];
                    @endphp
                    <div class="group">
                        <label for="subject" class="block text-sm font-semibold text-school-navy mb-1.5">Materia</label>
                        <div class="relative">
                            <select name="subject" id="subject"
                                class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                                <option value="">Seleccionar materia...</option>
                                @foreach ($rubricSubjects as $subj)
                                <option value="{{ $subj }}" {{ old('subject', $rubric->subject ?? '') == $subj ? 'selected' : '' }}>{{ $subj }}</option>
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
                                <option value="Kinder" {{ old('level', $rubric->level ?? '') == 'Kinder' ? 'selected' : '' }}>Kinder</option>
                                <option value="Primaria" {{ old('level', $rubric->level ?? '') == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                                <option value="Ambos" {{ old('level', $rubric->level ?? '') == 'Ambos' ? 'selected' : '' }}>Ambos</option>
                            </select>
                            <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="group">
                        <label class="flex items-center gap-3 p-4 bg-school-light rounded-xl cursor-pointer hover:bg-school-light/80 transition mt-6">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $rubric->is_active ?? true) ? 'checked' : '' }}
                                class="w-5 h-5 rounded border-gray-300 text-school-blue focus:ring-school-blue">
                            <span class="text-sm font-medium text-school-navy">Rúbrica activa</span>
                        </label>
                    </div>
                </div>
                <div class="group mt-5">
                    <label for="description" class="block text-sm font-semibold text-school-navy mb-1.5">Descripción</label>
                    <div class="relative">
                        <textarea name="description" id="description" rows="2"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none">{{ old('description', $rubric->description ?? '') }}</textarea>
                        <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    </div>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-school-green/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-school-navy">Criterios de Evaluación</h4>
                            <p class="text-xs text-school-gray">Agrega y ordena los criterios con su puntuación máxima.</p>
                        </div>
                    </div>
                    <button type="button" @click="addCriterion()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-school-blue text-white rounded-xl hover:bg-school-navy font-medium transition text-sm shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Agregar
                    </button>
                </div>

                <div class="space-y-3" id="criteria-container">
                    <template x-for="(criterion, index) in criteria" :key="index">
                        <div class="flex items-start gap-3 p-4 bg-school-light rounded-xl border border-gray-100 hover:border-school-blue/20 hover:shadow-sm transition-all">
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-school-navy mb-1 block" x-text="'Criterio #' + (index + 1)"></label>
                                <input type="text" x-model="criterion.name" :name="'criteria_name_' + index"
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-white text-sm"
                                    placeholder="Nombre del criterio">
                            </div>
                            <div class="w-32">
                                <label class="text-xs font-semibold text-school-navy mb-1 block">Puntaje máximo</label>
                                <input type="number" x-model="criterion.max_score" :name="'criteria_score_' + index" step="0.1" min="0"
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-white text-sm"
                                    placeholder="Pts">
                            </div>
                            <button type="button" @click="removeCriterion(index)"
                                class="p-2.5 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition mt-5 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </template>
                </div>

                <input type="hidden" name="criteria" x-bind:value="JSON.stringify(criteria)">
                @error('criteria') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center gap-4">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($rubric) ? 'Actualizar Rúbrica' : 'Guardar Rúbrica' }}
            </button>
            <a href="{{ route('admin.rubrics.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-white border border-transparent hover:border-gray-200">Cancelar</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function rubricBuilder() {
    const initial = @json(old('criteria', isset($rubric) ? json_encode($rubric->criteria) : '[]'));
    let parsed = [];
    try {
        parsed = typeof initial === 'string' ? JSON.parse(initial) : initial;
    } catch(e) {}
    if (!Array.isArray(parsed) || parsed.length === 0) {
        parsed = [{ name: '', max_score: '' }];
    }
    return {
        criteria: parsed,
        addCriterion() {
            this.criteria.push({ name: '', max_score: '' });
        },
        removeCriterion(index) {
            if (this.criteria.length > 1) {
                this.criteria.splice(index, 1);
            }
        }
    };
}
</script>
@endpush
@endsection