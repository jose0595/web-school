@extends('layouts.app')

@section('title', 'Subir Documentos - Postulación')

@section('content')
<section class="pt-32 pb-24 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-school-blue/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-school-navy mb-4">Completa tu Postulación</h1>
            <p class="text-school-gray text-lg">
                Tu postulación para <strong class="text-school-blue">{{ $application->jobPosting->title }}</strong> está siendo procesada.
            </p>
            <p class="text-school-gray mt-2">Agrega los documentos solicitados y al final presiona "Enviar documentos".</p>
        </div>

        <div x-data="jobDocs()" x-init="loadedDocs = {{ $application->documents->toJson() }}">
            <div x-show="submitted" class="bg-school-green/5 border border-school-green/20 rounded-2xl p-8 mb-8 text-center">
                <svg class="w-16 h-16 text-school-green mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="text-2xl font-bold text-school-navy mb-2">¡Documentos enviados!</h3>
                <p class="text-school-gray">Hemos recibido tus documentos. El equipo de selección los revisará.</p>
            </div>

            <template x-if="!submitted">
                <div>
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-school-blue/10 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-school-navy">Documentos del Solicitante</h3>
                        </div>

                        <div class="space-y-3 mb-6">
                            <template x-for="(doc, i) in queue" :key="i">
                                <div class="flex items-center justify-between p-3 bg-school-light rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <div>
                                            <p class="font-medium text-school-navy text-sm" x-text="doc.name"></p>
                                            <p class="text-xs text-school-gray" x-text="doc.file.name"></p>
                                        </div>
                                    </div>
                                    <button @click="queue.splice(i, 1)" class="text-red-400 hover:text-red-600 transition p-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3 items-end">
                            <div>
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">Tipo *</label>
                                <select x-model="form.name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition bg-white">
                                    <option value="">Selecciona</option>
                                    <option value="Identificación oficial">Identificación oficial</option>
                                    <option value="Comprobante de domicilio">Comprobante de domicilio</option>
                                    <option value="CURP">CURP</option>
                                    <option value="Acta de nacimiento">Acta de nacimiento</option>
                                    <option value="Comprobante de estudios">Comprobante de estudios</option>
                                    <option value="Cartas de recomendación">Cartas de recomendación</option>
                                    <option value="Certificaciones">Certificaciones</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-school-navy mb-1.5">Archivo *</label>
                                <div class="relative">
                                    <input type="file" x-ref="fileInput" @change="form.file = $event.target.files[0]" accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full px-4 py-3 rounded-xl border bg-white file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-school-blue/10 file:text-school-blue file:font-semibold hover:file:bg-school-blue/20 transition outline-none"
                                        :class="form.file ? 'border-school-green' : 'border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20'">
                                    <div x-show="form.file" class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                                        <svg class="w-5 h-5 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </div>
                                <p x-show="form.file" x-text="form.file.name" class="text-xs text-school-green mt-1.5 truncate"></p>
                            </div>
                            <button @click="add()" :disabled="!form.name || !form.file"
                                class="px-6 py-3 bg-school-blue text-white font-semibold rounded-xl hover:bg-school-blue/90 transition-all shadow-lg h-fit disabled:opacity-40 disabled:cursor-not-allowed"
                                :class="!form.name || !form.file ? 'opacity-40 cursor-not-allowed' : ''">
                                Agregar
                            </button>
                        </div>
                    </div>

                    <div class="text-center">
                        <button @click="submitAll()" :disabled="queue.length === 0"
                            class="px-10 py-4 bg-school-green text-white font-bold text-lg rounded-2xl hover:bg-school-green/90 transition-all shadow-lg hover:shadow-xl disabled:opacity-40 disabled:cursor-not-allowed"
                            x-text="'Enviar documentos (' + queue.length + ')'">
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
function jobDocs() {
    return {
        form: { name: '', file: null },
        queue: [],
        submitted: {{ $application->documents_submitted ? 'true' : 'false' }},

        add() {
            if (!this.form.name || !this.form.file) return;
            this.queue.push({ ...this.form });
            this.form = { name: '', file: null };
            this.$refs.fileInput.value = '';
        },

        async submitAll() {
            if (this.queue.length === 0) return;

            const fd = new FormData();
            this.queue.forEach((d, i) => {
                fd.append(`docs[${i}][name]`, d.name);
                fd.append(`docs[${i}][file]`, d.file);
            });

            try {
                const resp = await fetch('{{ route("jobs.documents.store", $application->access_token) }}', {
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