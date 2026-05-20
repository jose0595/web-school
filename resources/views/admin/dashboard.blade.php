@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Maestros</p>
                <p class="text-3xl font-bold text-school-blue mt-1">{{ $teacherCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-blue/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Vacantes</p>
                <p class="text-3xl font-bold text-school-orange mt-1">{{ $jobCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-orange/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Mensajes</p>
                <p class="text-3xl font-bold text-school-light-blue mt-1">{{ $messageCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-light-blue/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Admisiones</p>
                <p class="text-3xl font-bold text-school-green mt-1">{{ $admissionCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-green/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Pendientes</p>
                <p class="text-3xl font-bold text-school-orange mt-1">{{ $pendingAdmissions }}</p>
            </div>
            <div class="w-12 h-12 bg-school-orange/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">No leídos</p>
                <p class="text-3xl font-bold text-red-500 mt-1">{{ $unreadMessages }}</p>
            </div>
            <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Postulaciones</p>
                <p class="text-3xl font-bold text-school-brown mt-1">{{ $jobApplicationCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-brown/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Alumnos</p>
                <p class="text-3xl font-bold text-school-green mt-1">{{ $studentCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-green/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Calificaciones</p>
                <p class="text-3xl font-bold text-school-orange mt-1">{{ $gradeCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-orange/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Grupos</p>
                <p class="text-3xl font-bold text-school-brown mt-1">{{ $groupCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-brown/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Rúbricas</p>
                <p class="text-3xl font-bold text-school-light-blue mt-1">{{ $rubricCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-light-blue/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-light-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Materiales</p>
                <p class="text-3xl font-bold text-school-blue mt-1">{{ $materialCount }}</p>
            </div>
            <div class="w-12 h-12 bg-school-blue/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all hover:-translate-y-0.5 duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-school-gray">Mensajes Internos</p>
                <p class="text-3xl font-bold text-school-gray mt-1">{{ $unreadInternalMessages }}</p>
            </div>
            <div class="w-12 h-12 bg-school-gray/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-school-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all">
        <h2 class="text-lg font-bold text-school-navy mb-4">Mensajes Recientes</h2>
        @if ($recentMessages->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 text-left">
                        <th class="pb-3 font-semibold text-school-gray">Nombre</th>
                        <th class="pb-3 font-semibold text-school-gray">Correo</th>
                        <th class="pb-3 font-semibold text-school-gray">Mensaje</th>
                        <th class="pb-3 font-semibold text-school-gray">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentMessages as $msg)
                    <tr class="border-b border-gray-50 hover:bg-school-light/50 transition">
                        <td class="py-3 font-medium text-school-navy">{{ $msg->name }}</td>
                        <td class="py-3 text-school-gray">{{ $msg->email }}</td>
                        <td class="py-3 text-school-gray max-w-xs truncate">{{ $msg->message }}</td>
                        <td class="py-3">
                            @if ($msg->is_read)
                            <span class="px-2.5 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">Leído</span>
                            @else
                            <span class="px-2.5 py-1 bg-school-orange/10 text-school-orange text-xs rounded-full font-medium">Nuevo</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-school-gray py-4">No hay mensajes aún.</p>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-school-navy">Acceso Rápido</h2>
        </div>
        <div class="space-y-3">
            <a href="{{ route('admin.admissions.index') }}" class="flex items-center gap-4 p-4 bg-school-light rounded-xl hover:bg-school-blue/10 transition-all group">
                <div class="w-10 h-10 bg-school-green/10 rounded-xl flex items-center justify-center group-hover:bg-school-green/20 transition-all">
                    <svg class="w-5 h-5 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-school-navy">Solicitudes de Admisión</p>
                    <p class="text-sm text-school-gray">{{ $pendingAdmissions }} pendientes por revisar</p>
                </div>
                <svg class="w-5 h-5 text-school-gray group-hover:text-school-blue transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-4 p-4 bg-school-light rounded-xl hover:bg-school-blue/10 transition-all group">
                <div class="w-10 h-10 bg-school-orange/10 rounded-xl flex items-center justify-center group-hover:bg-school-orange/20 transition-all">
                    <svg class="w-5 h-5 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-school-navy">Mensajes de Contacto</p>
                    <p class="text-sm text-school-gray">{{ $unreadMessages }} sin leer</p>
                </div>
                <svg class="w-5 h-5 text-school-gray group-hover:text-school-blue transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('admin.teachers.index') }}" class="flex items-center gap-4 p-4 bg-school-light rounded-xl hover:bg-school-blue/10 transition-all group">
                <div class="w-10 h-10 bg-school-blue/10 rounded-xl flex items-center justify-center group-hover:bg-school-blue/20 transition-all">
                    <svg class="w-5 h-5 text-school-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-school-navy">Gestionar Maestros</p>
                    <p class="text-sm text-school-gray">{{ $teacherCount }} registrados</p>
                </div>
                <svg class="w-5 h-5 text-school-gray group-hover:text-school-blue transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('admin.students.index') }}" class="flex items-center gap-4 p-4 bg-school-light rounded-xl hover:bg-school-green/10 transition-all group">
                <div class="w-10 h-10 bg-school-green/10 rounded-xl flex items-center justify-center group-hover:bg-school-green/20 transition-all">
                    <svg class="w-5 h-5 text-school-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-school-navy">Gestionar Alumnos</p>
                    <p class="text-sm text-school-gray">{{ $studentCount }} inscritos</p>
                </div>
                <svg class="w-5 h-5 text-school-gray group-hover:text-school-blue transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('admin.materials.index') }}" class="flex items-center gap-4 p-4 bg-school-light rounded-xl hover:bg-school-orange/10 transition-all group">
                <div class="w-10 h-10 bg-school-orange/10 rounded-xl flex items-center justify-center group-hover:bg-school-orange/20 transition-all">
                    <svg class="w-5 h-5 text-school-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-school-navy">Material de Trabajo</p>
                    <p class="text-sm text-school-gray">{{ $materialCount }} recursos</p>
                </div>
                <svg class="w-5 h-5 text-school-gray group-hover:text-school-blue transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>
@endsection
