@extends('layouts.admin')

@section('title', 'Detalle de Solicitud')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.job-applications.index') }}" class="inline-flex items-center gap-2 text-school-gray hover:text-school-blue transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a solicitudes
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
        <div class="flex items-start justify-between mb-8">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-school-brown to-amber-700 flex items-center justify-center text-white text-2xl font-bold shadow-sm">
                        {{ substr($jobApplication->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-school-navy">{{ $jobApplication->name }}</h2>
                        <p class="text-school-gray mt-1">Aplicó a: <span class="font-semibold text-school-blue">{{ $jobApplication->jobPosting->title }}</span></p>
                    </div>
                </div>
            </div>
            <span class="px-4 py-2 rounded-xl text-sm font-semibold inline-flex items-center gap-1.5
                {{ $jobApplication->status === 'reviewed' ? 'bg-school-light-blue/10 text-school-light-blue' : '' }}
                {{ $jobApplication->status === 'interview' ? 'bg-school-brown/10 text-school-brown' : '' }}
                {{ $jobApplication->status === 'hired' ? 'bg-school-green/10 text-school-green' : '' }}
                {{ $jobApplication->status === 'rejected' ? 'bg-red-50 text-red-500' : '' }}
                {{ $jobApplication->status === 'pending' ? 'bg-school-orange/10 text-school-orange' : '' }}">
                @if ($jobApplication->status === 'hired')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif ($jobApplication->status === 'rejected')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
                {{ $jobApplication->status === 'reviewed' ? 'Revisado' : ($jobApplication->status === 'interview' ? 'Entrevista' : ($jobApplication->status === 'hired' ? 'Contratado' : ($jobApplication->status === 'rejected' ? 'Rechazado' : 'Pendiente'))) }}
            </span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 mb-8">
            <div class="p-5 bg-school-light rounded-xl border border-gray-100">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <p class="text-xs font-semibold text-school-gray uppercase tracking-wider">Correo</p>
                </div>
                <p class="font-medium text-school-navy">{{ $jobApplication->email }}</p>
            </div>
            <div class="p-5 bg-school-light rounded-xl border border-gray-100">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <p class="text-xs font-semibold text-school-gray uppercase tracking-wider">Teléfono</p>
                </div>
                <p class="font-medium text-school-navy">{{ $jobApplication->phone }}</p>
            </div>
            <div class="p-5 bg-school-light rounded-xl border border-gray-100">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <p class="text-xs font-semibold text-school-gray uppercase tracking-wider">Vacante</p>
                </div>
                <p class="font-medium text-school-navy">{{ $jobApplication->jobPosting->title }}</p>
            </div>
            <div class="p-5 bg-school-light rounded-xl border border-gray-100">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-school-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs font-semibold text-school-gray uppercase tracking-wider">Fecha</p>
                </div>
                <p class="font-medium text-school-navy">{{ $jobApplication->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="p-5 bg-school-light rounded-xl border border-gray-100">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <p class="text-xs font-semibold text-school-gray uppercase tracking-wider">CV</p>
                </div>
                @if ($jobApplication->cv)
                    <a href="{{ asset('storage/' . $jobApplication->cv) }}" target="_blank" class="inline-flex items-center gap-1 text-school-blue hover:text-school-blue/80 font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ basename($jobApplication->cv) }}
                    </a>
                @else
                    <span class="text-school-gray">No adjuntó CV</span>
                @endif
            </div>
        </div>

        <div class="mb-8">
            <h3 class="font-semibold text-school-navy mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Mensaje del postulante
            </h3>
            <div class="p-5 bg-school-light rounded-xl text-school-gray leading-relaxed border border-gray-100">
                {{ $jobApplication->message }}
            </div>
        </div>

        <div class="bg-school-light rounded-2xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Cambiar estado
            </h3>

            @if (in_array($jobApplication->status, ['hired', 'rejected']))
                <div class="flex items-center gap-3">
                    @if ($jobApplication->status === 'hired')
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-school-green/10 text-school-green rounded-xl font-semibold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Contratado
                        </span>
                        <span class="text-sm text-school-gray">Vacante cerrada</span>
                    @else
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-50 text-red-500 rounded-xl font-semibold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Rechazado
                        </span>
                        <span class="text-sm text-school-gray">Postulación cerrada</span>
                    @endif
                </div>
            @else
                <form method="POST" action="{{ route('admin.job-applications.update', $jobApplication) }}" class="flex items-center gap-4">
                    @csrf
                    @method('PUT')
                    <select name="status"
                        class="px-4 py-2.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none text-sm bg-white">
                        @php
                            $options = [
                                'pending' => ['reviewed' => 'Revisado', 'rejected' => 'Rechazado'],
                                'reviewed' => ['interview' => 'Entrevista', 'rejected' => 'Rechazado'],
                                'interview' => ['hired' => 'Contratado', 'rejected' => 'Rechazado'],
                            ];
                            $available = $options[$jobApplication->status] ?? [];
                        @endphp
                        @foreach ($available as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-lg transition-all text-sm">
                        Actualizar
                    </button>
                </form>
            @endif
        </div>

        @if (in_array($jobApplication->status, ['reviewed', 'interview', 'hired']))
        <div class="bg-school-light rounded-2xl p-5 mb-6 border border-gray-100 flex items-center gap-3 flex-wrap">
            @if ($jobApplication->documents_submitted)
                <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-school-green/10 text-school-green text-sm rounded-xl font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Documentos recibidos
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-school-orange/10 text-school-orange text-sm rounded-xl font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Esperando documentos
                </span>
                <a href="{{ route('jobs.documents', $jobApplication->access_token) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-school-blue/5 text-school-blue text-sm rounded-xl hover:bg-school-blue/10 font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    Enlace de subida
                </a>
            @endif
        </div>
        @endif

        {{-- Admin document upload --}}
        @if (!in_array($jobApplication->status, ['rejected']) && !$jobApplication->documents_submitted)
        <div class="bg-school-light rounded-2xl p-6 mb-6 border border-gray-100" x-data="adminJobDocs()">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Subir documentos (Admin)
            </h3>

            <div class="space-y-3 mb-4">
                <template x-for="(doc, i) in queue" :key="i">
                    <div class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-school-navy text-sm" x-text="doc.name"></p>
                                <p class="text-xs text-school-gray" x-text="doc.file.name"></p>
                            </div>
                        </div>
                        <button @click="queue.splice(i, 1)" class="text-red-400 hover:text-red-600 transition p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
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
                        <div x-show="form.file" class="absolute right-3 top-1/2 -translate-y-1/2">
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

            <div class="mt-6 text-center" x-show="queue.length > 0">
                <button @click="submitAll()" :disabled="queue.length === 0"
                    class="px-8 py-3 bg-school-green text-white font-semibold rounded-xl hover:bg-school-green/90 transition-all shadow-lg disabled:opacity-40 disabled:cursor-not-allowed"
                    x-text="'Enviar documentos (' + queue.length + ')'">
                </button>
            </div>
        </div>
        @endif

        @if ($jobApplication->documents->count() > 0)
        <div class="bg-school-light rounded-2xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Documentos subidos
                <span class="ml-auto px-2 py-0.5 bg-school-blue/10 text-school-blue text-xs rounded-full font-medium">{{ $jobApplication->documents->count() }}</span>
            </h3>
            <div class="space-y-2">
                @foreach ($jobApplication->documents as $doc)
                <div class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-school-blue/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="font-medium text-school-navy text-sm">{{ $doc->name }}</span>
                    </div>
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Ver
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <a href="mailto:{{ $jobApplication->email }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Responder por correo
            </a>
            <form action="{{ route('admin.job-applications.destroy', $jobApplication) }}" method="POST"
                  data-confirm="¿Eliminar esta solicitud?"
                  data-text="Se eliminará permanentemente la solicitud de {{ $jobApplication->name }}.">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 text-red-500 font-semibold hover:text-red-600 transition border border-red-200 rounded-xl hover:bg-red-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function adminJobDocs() {
    return {
        form: { name: '', file: null },
        queue: [],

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
                const resp = await fetch('{{ route("jobs.documents.store", $jobApplication->access_token) }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: fd
                });
                const json = await resp.json();
                if (json.ok) {
                    window.location.reload();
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