@extends('layouts.app')

@section('title', 'Subir Documentos - Admisión')

@section('content')
<section class="pt-32 pb-24 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-school-green/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-school-navy mb-4">¡Bienvenido a la Familia!</h1>
            <p class="text-school-gray text-lg">
                Tu solicitud para <strong class="text-school-blue">{{ $admission->student_name }}</strong> ha sido <strong class="text-school-green">aceptada</strong>.
            </p>
            <p class="text-school-gray mt-2">Agrega los documentos requeridos y al final presiona "Enviar documentos".</p>
        </div>

        <div x-data="admissionDocs()">
            <div x-show="submitted" class="bg-school-green/5 border border-school-green/20 rounded-2xl p-8 mb-8 text-center">
                <svg class="w-16 h-16 text-school-green mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="text-2xl font-bold text-school-navy mb-2">¡Documentos enviados!</h3>
                <p class="text-school-gray">Hemos recibido tus documentos. Nuestro equipo los revisará y te contactará pronto.</p>
            </div>

            <template x-if="!submitted">
                <div>
                    {{-- Student documents section --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-school-light-blue/10 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-school-navy">Documentos del Estudiante</h3>
                        </div>

                        <div class="space-y-3 mb-6">
                            <template x-for="(doc, i) in studentQueue" :key="i">
                                <div class="flex items-center justify-between p-3 bg-school-light rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <div>
                                            <p class="font-medium text-school-navy text-sm" x-text="doc.name"></p>
                                            <p class="text-xs text-school-gray" x-text="doc.file.name"></p>
                                        </div>
                                    </div>
                                    <button @click="studentQueue.splice(i, 1)" class="text-red-400 hover:text-red-600 transition p-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3 items-end">
                            <div>
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">Tipo *</label>
                                <select x-model="studentForm.name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition bg-white">
                                    <option value="">Selecciona</option>
                                    <option value="Acta de nacimiento">Acta de nacimiento</option>
                                    <option value="CURP">CURP</option>
                                    <option value="Cartilla de vacunación">Cartilla de vacunación</option>
                                    <option value="Fotografía infantil">Fotografía infantil</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">Archivo *</label>
                                <div class="relative">
                                    <input type="file" x-ref="studentFile" @change="studentForm.file = $event.target.files[0]" accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full px-4 py-3 rounded-xl border bg-white file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-school-light-blue/10 file:text-school-light-blue file:font-semibold hover:file:bg-school-light-blue/20 transition outline-none"
                                        :class="studentForm.file ? 'border-school-green' : 'border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20'">
                                    <div x-show="studentForm.file" class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                                        <svg class="w-5 h-5 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </div>
                                <p x-show="studentForm.file" x-text="studentForm.file.name" class="text-xs text-school-green mt-1.5 truncate"></p>
                            </div>
                            <button @click="addStudent()" :disabled="!studentForm.name || !studentForm.file"
                                class="px-6 py-3 bg-school-light-blue text-white font-semibold rounded-xl hover:bg-school-light-blue/90 transition-all shadow-lg h-fit disabled:opacity-40 disabled:cursor-not-allowed"
                                :class="!studentForm.name || !studentForm.file ? 'opacity-40 cursor-not-allowed' : ''">
                                Agregar
                            </button>
                        </div>
                    </div>

                    {{-- Parent documents section --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-school-orange/10 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-school-navy">Documentos del Padre/Tutor</h3>
                        </div>

                        <div class="space-y-3 mb-6">
                            <template x-for="(doc, i) in parentQueue" :key="i">
                                <div class="flex items-center justify-between p-3 bg-school-light rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <div>
                                            <p class="font-medium text-school-navy text-sm" x-text="doc.name"></p>
                                            <p class="text-xs text-school-gray" x-text="doc.file.name"></p>
                                        </div>
                                    </div>
                                    <button @click="parentQueue.splice(i, 1)" class="text-red-400 hover:text-red-600 transition p-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3 items-end">
                            <div>
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">Tipo *</label>
                                <select x-model="parentForm.name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition bg-white">
                                    <option value="">Selecciona</option>
                                    <option value="Identificación oficial">Identificación oficial</option>
                                    <option value="Comprobante de domicilio">Comprobante de domicilio</option>
                                    <option value="CURP">CURP</option>
                                    <option value="Acta de nacimiento">Acta de nacimiento</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">Archivo *</label>
                                <div class="relative">
                                    <input type="file" x-ref="parentFile" @change="parentForm.file = $event.target.files[0]" accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full px-4 py-3 rounded-xl border bg-white file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-school-orange/10 file:text-school-orange file:font-semibold hover:file:bg-school-orange/20 transition outline-none"
                                        :class="parentForm.file ? 'border-school-green' : 'border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20'">
                                    <div x-show="parentForm.file" class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                                        <svg class="w-5 h-5 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </div>
                                <p x-show="parentForm.file" x-text="parentForm.file.name" class="text-xs text-school-green mt-1.5 truncate"></p>
                            </div>
                            <button @click="addParent()" :disabled="!parentForm.name || !parentForm.file"
                                class="px-6 py-3 bg-school-orange text-white font-semibold rounded-xl hover:bg-school-orange/90 transition-all shadow-lg h-fit disabled:opacity-40 disabled:cursor-not-allowed"
                                :class="!parentForm.name || !parentForm.file ? 'opacity-40 cursor-not-allowed' : ''">
                                Agregar
                            </button>
                        </div>
                    </div>

                    <div class="text-center">
                        <button @click="submitAll()" :disabled="totalCount === 0"
                            class="px-10 py-4 bg-school-green text-white font-bold text-lg rounded-2xl hover:bg-school-green/90 transition-all shadow-lg hover:shadow-xl disabled:opacity-40 disabled:cursor-not-allowed"
                            x-text="'Enviar documentos (' + totalCount + ')'">
                        </button>
                        <p class="text-sm text-school-gray mt-3">Una vez enviados, no podrás agregar más documentos.</p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

@push('scripts')
<script>
function admissionDocs() {
    return {
        studentForm: { name: '', file: null },
        parentForm: { name: '', file: null },
        studentQueue: [],
        parentQueue: [],
        submitted: {{ $admission->documents_submitted ? 'true' : 'false' }},

        get totalCount() { return this.studentQueue.length + this.parentQueue.length; },

        addStudent() {
            if (!this.studentForm.name || !this.studentForm.file) return;
            this.studentQueue.push({ ...this.studentForm });
            this.studentForm = { name: '', file: null };
            this.$refs.studentFile.value = '';
        },

        addParent() {
            if (!this.parentForm.name || !this.parentForm.file) return;
            this.parentQueue.push({ ...this.parentForm });
            this.parentForm = { name: '', file: null };
            this.$refs.parentFile.value = '';
        },

        async submitAll() {
            if (this.totalCount === 0) return;

            const fd = new FormData();
            this.studentQueue.forEach((d, i) => {
                fd.append(`docs[${i}][category]`, 'student');
                fd.append(`docs[${i}][name]`, d.name);
                fd.append(`docs[${i}][file]`, d.file);
            });
            this.parentQueue.forEach((d, i) => {
                const idx = this.studentQueue.length + i;
                fd.append(`docs[${idx}][category]`, 'parent');
                fd.append(`docs[${idx}][name]`, d.name);
                fd.append(`docs[${idx}][file]`, d.file);
            });

            try {
                const resp = await fetch('{{ route("admissions.documents.store", $admission->access_token) }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: fd
                });
                const json = await resp.json();
                if (json.ok) {
                    this.submitted = true;
                } else {
                    alert(json.message || 'Error al enviar documentos');
                }
            } catch (e) {
                alert('Error de conexión');
            }
        }
    }
}
</script>
@endpush
@endsection