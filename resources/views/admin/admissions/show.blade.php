@extends('layouts.admin')

@section('title', 'Solicitud de ' . $admission->student_name)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.admissions.index') }}" class="inline-flex items-center gap-2 text-school-gray hover:text-school-blue transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a solicitudes
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
        <div class="flex items-start justify-between mb-8">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-school-green to-green-600 flex items-center justify-center text-white text-2xl font-bold shadow-sm">
                        {{ substr($admission->student_name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-school-navy">{{ $admission->student_name }}</h2>
                        <p class="text-school-gray">{{ $admission->level }} · {{ $admission->student_age }} años</p>
                    </div>
                </div>
            </div>
            <span class="text-sm text-school-gray bg-school-light px-3 py-1.5 rounded-lg flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $admission->created_at->format('d/m/Y H:i') }}
            </span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 mb-8">
            <div class="bg-school-light rounded-xl p-5 border border-gray-100">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider">Padre/Tutor</h3>
                </div>
                <p class="text-school-navy font-semibold">{{ $admission->parent_name }}</p>
            </div>
            <div class="bg-school-light rounded-xl p-5 border border-gray-100">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider">Contacto</h3>
                </div>
                <p class="text-school-navy font-medium">{{ $admission->parent_email }}</p>
                <p class="text-school-gray text-sm">{{ $admission->parent_phone }}</p>
            </div>
        </div>

        @if ($admission->message)
        <div class="bg-school-light rounded-2xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Mensaje adicional
            </h3>
            <p class="text-school-dark leading-relaxed whitespace-pre-wrap">{{ $admission->message }}</p>
        </div>
        @endif

        <div class="bg-school-light rounded-2xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Estado actual
            </h3>

            @if (in_array($admission->status, ['accepted', 'rejected']))
                <div class="flex items-center gap-3">
                    @if ($admission->status === 'accepted')
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-school-green/10 text-school-green rounded-xl font-semibold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Aceptada
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-50 text-red-500 rounded-xl font-semibold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Rechazada
                        </span>
                    @endif
                    <span class="text-sm text-school-gray">Solicitud cerrada</span>
                </div>
            @else
                @php
                    $admOpts = ['pending' => ['in_review' => 'En revisión', 'rejected' => 'Rechazada'], 'in_review' => ['accepted' => 'Aceptada', 'rejected' => 'Rechazada']];
                @endphp
                <form method="POST" action="{{ route('admin.admissions.update', $admission) }}" class="flex items-center gap-4">
                    @csrf
                    @method('PUT')
                    <select name="status"
                        class="px-4 py-2.5 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none text-sm bg-white">
                        @foreach ($admOpts[$admission->status] ?? [] as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-lg transition-all text-sm">
                        Actualizar
                    </button>
                </form>
            @endif
        </div>

            @php
                $studentDocs = $admission->documents->where('category', 'student');
                $parentDocs = $admission->documents->where('category', 'parent');
            @endphp

            @if ($admission->status === 'accepted')
            <div class="bg-school-light rounded-2xl p-5 mb-6 border border-gray-100 flex items-center gap-3">
                @if ($admission->documents_submitted)
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-school-green/10 text-school-green text-sm rounded-xl font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Documentos recibidos
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-school-orange/10 text-school-orange text-sm rounded-xl font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Esperando documentos
                    </span>
                    <a href="{{ route('admissions.documents', $admission->access_token) }}" target="_blank" class="text-school-blue hover:text-school-blue/80 text-sm font-medium transition">Enlace de subida</a>
                @endif
            </div>
            @endif

        @if ($studentDocs->count() > 0)
        <div class="bg-school-light rounded-2xl p-6 mb-6 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Documentos del Estudiante
            </h3>
            <div class="space-y-2">
                @foreach ($studentDocs as $doc)
                <div class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-school-light-blue/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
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

        @if ($parentDocs->count() > 0)
        <div class="bg-school-light rounded-2xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Documentos del Padre/Tutor
            </h3>
            <div class="space-y-2">
                @foreach ($parentDocs as $doc)
                <div class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-school-orange/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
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
            <a href="mailto:{{ $admission->parent_email }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Responder por correo
            </a>
            <form action="{{ route('admin.admissions.destroy', $admission) }}" method="POST" class="ml-auto"
                  data-confirm="¿Eliminar esta solicitud?"
                  data-text="Se eliminará permanentemente la solicitud de {{ $admission->student_name }}.">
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
        @endif

        <div class="bg-school-light rounded-xl p-6 mb-8 border border-gray-100">
            <h3 class="text-sm font-semibold text-school-gray uppercase tracking-wider mb-4">Estado actual</h3>

            @if (in_array($admission->status, ['accepted', 'rejected']))
                <div class="flex items-center gap-3">
                    @if ($admission->status === 'accepted')
                        <span class="px-4 py-2 bg-school-green/10 text-school-green rounded-xl font-semibold text-sm">✔ Aceptada</span>
                    @else
                        <span class="px-4 py-2 bg-red-50 text-red-500 rounded-xl font-semibold text-sm">✖ Rechazada</span>
                    @endif
                    <span class="text-sm text-school-gray">Solicitud cerrada</span>
                </div>
            @else
                @php
                    $admOpts = ['pending' => ['in_review' => 'En revisión', 'rejected' => 'Rechazada'], 'in_review' => ['accepted' => 'Aceptada', 'rejected' => 'Rechazada']];
                @endphp
                <form method="POST" action="{{ route('admin.admissions.update', $admission) }}" class="flex items-center gap-4">
                    @csrf
                    @method('PUT')
                    <select name="status"
                        class="px-4 py-2 rounded-xl border border-gray-300 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none text-sm">
                        @foreach ($admOpts[$admission->status] ?? [] as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2 bg-school-blue text-white font-semibold rounded-xl hover:bg-school-blue/90 transition-all text-sm">
                        Actualizar
                    </button>
                </form>
            @endif
        </div>

            @php
                $studentDocs = $admission->documents->where('category', 'student');
                $parentDocs = $admission->documents->where('category', 'parent');
            @endphp

            @if ($admission->status === 'accepted')
            <div class="bg-school-light rounded-xl p-4 mb-6 border border-gray-100 flex items-center gap-3">
                @if ($admission->documents_submitted)
                    <span class="px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">✔ Documentos recibidos</span>
                @else
                    <span class="px-3 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">⏳ Esperando documentos</span>
                    <a href="{{ route('admissions.documents', $admission->access_token) }}" target="_blank" class="text-school-blue hover:text-school-blue/80 text-sm font-medium transition">Enlace de subida</a>
                @endif
            </div>
            @endif

        @if ($studentDocs->count() > 0)
        <div class="bg-school-light rounded-xl p-6 mb-6 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Documentos del Estudiante
            </h3>
            <ul class="space-y-2">
                @foreach ($studentDocs as $doc)
                <li class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm">
                    <span class="font-medium text-school-navy text-sm">{{ $doc->name }}</span>
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-school-blue hover:text-school-blue/80 text-sm font-medium flex items-center gap-1">Ver
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        @if ($parentDocs->count() > 0)
        <div class="bg-school-light rounded-xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xs font-semibold text-school-gray uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Documentos del Padre/Tutor
            </h3>
            <ul class="space-y-2">
                @foreach ($parentDocs as $doc)
                <li class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm">
                    <span class="font-medium text-school-navy text-sm">{{ $doc->name }}</span>
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-school-blue hover:text-school-blue/80 text-sm font-medium flex items-center gap-1">Ver
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <a href="mailto:{{ $admission->parent_email }}" class="inline-flex items-center gap-2 px-6 py-3 bg-school-blue text-white font-semibold rounded-xl hover:bg-school-blue/90 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Responder por correo
            </a>
            <a href="{{ route('admin.admissions.index') }}" class="px-6 py-3 text-school-gray font-semibold hover:text-school-navy transition">
                Volver
            </a>
            <form action="{{ route('admin.admissions.destroy', $admission) }}" method="POST" class="ml-auto"
                  data-confirm="¿Eliminar esta solicitud?"
                  data-text="Se eliminará permanentemente la solicitud de {{ $admission->student_name }}.">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 text-red-500 font-semibold hover:text-red-600 transition border border-red-200 rounded-xl hover:bg-red-50">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
