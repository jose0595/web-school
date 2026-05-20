@extends('layouts.admin')

@section('title', 'Materiales')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-school-gray">Gestiona los materiales educativos.</p>
        <p class="text-xs text-school-gray/60 mt-1">{{ $materials->count() }} registrados</p>
    </div>
    <a href="{{ route('admin.materials.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Subir Material
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
    @if ($materials->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Título</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Materia</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Nivel</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Subido por</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Archivo</th>
                    <th class="px-6 py-4 text-left font-semibold text-school-gray text-xs uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-4 text-right font-semibold text-school-gray text-xs uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($materials as $material)
                <tr class="hover:bg-school-light/50 transition-all duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-school-blue to-school-navy flex items-center justify-center text-white shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <span class="font-semibold text-school-navy">{{ $material->title }}</span>
                                @if ($material->description)
                                <p class="text-xs text-school-gray/60 max-w-xs truncate">{{ $material->description }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-school-gray">{{ $material->subject ?? '—' }}</td>
                    <td class="px-6 py-4">
                        @if ($material->level)
                        <span class="px-3 py-1 bg-school-light-blue/10 text-school-light-blue text-xs rounded-full font-medium">{{ $material->level }}</span>
                        @else
                        <span class="text-school-gray/50 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-school-gray">{{ $material->teacher->name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        @if ($material->file_path)
                        <a href="{{ Storage::url($material->file_path) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Ver archivo
                        </a>
                        @else
                        <span class="text-school-gray/50 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if ($material->is_active)
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-school-green/10 text-school-green text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-school-green rounded-full"></span>
                            Activo
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-500 text-xs rounded-full font-medium">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                            Inactivo
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.materials.edit', $material) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-school-blue/5 text-school-blue rounded-xl hover:bg-school-blue/10 font-medium transition text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                            <form action="{{ route('admin.materials.destroy', $material) }}" method="POST"
                                  data-confirm="¿Eliminar este material?"
                                  data-text="Se eliminará permanentemente {{ $material->title }}.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 bg-red-50 text-red-500 rounded-xl hover:bg-red-100 font-medium transition text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-16 px-6">
        <div class="w-20 h-20 bg-school-light rounded-2xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-school-gray/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
        <p class="text-school-gray font-semibold mb-1">No hay materiales registrados</p>
        <p class="text-sm text-school-gray/60">Comienza subiendo el primer material educativo.</p>
    </div>
    @endif
</div>
@endsection
