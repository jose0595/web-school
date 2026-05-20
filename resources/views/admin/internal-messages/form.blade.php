@extends('layouts.admin')

@section('title', 'Nuevo Mensaje')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ route('admin.internal-messages.store') }}"
          method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
          data-validate>
        @csrf

        <div class="bg-gradient-to-r from-school-blue to-school-navy px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Nuevo Mensaje</h3>
                    <p class="text-sm text-white/70">Envía un mensaje interno a otro usuario del sistema.</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-6">

            <div class="group">
                <label for="receiver_id" class="block text-sm font-semibold text-school-navy mb-1.5">Destinatario <span class="text-red-400">*</span></label>
                <div class="relative">
                    <select name="receiver_id" id="receiver_id" required
                        class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 appearance-none cursor-pointer">
                        <option value="">Seleccionar destinatario...</option>
                        @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('receiver_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} <span class="text-school-gray">({{ ucfirst($user->role ?? 'usuario') }})</span></option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="w-4 h-4 text-school-gray/40 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                @error('receiver_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="group">
                <label for="subject" class="block text-sm font-semibold text-school-navy mb-1.5">Asunto <span class="text-red-400">*</span></label>
                <div class="relative">
                    <input type="text" name="subject" id="subject" required value="{{ old('subject') }}"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50"
                        placeholder="Asunto del mensaje">
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                </div>
                @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="group">
                <label for="body" class="block text-sm font-semibold text-school-navy mb-1.5">Mensaje <span class="text-red-400">*</span></label>
                <div class="relative">
                    <textarea name="body" id="body" rows="6" required
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-school-blue focus:ring-2 focus:ring-school-blue/20 transition outline-none bg-school-light/50 resize-none"
                        placeholder="Escribe tu mensaje aquí...">{{ old('body') }}</textarea>
                    <svg class="w-5 h-5 text-school-gray/40 absolute left-3 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center gap-4">
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-school-blue to-school-navy text-white font-semibold rounded-xl hover:shadow-xl hover:-translate-y-0.5 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Enviar Mensaje
            </button>
            <a href="{{ route('admin.internal-messages.index') }}" class="px-8 py-3.5 text-school-gray font-semibold hover:text-school-navy transition rounded-xl hover:bg-white border border-transparent hover:border-gray-200">Cancelar</a>
        </div>
    </form>
</div>
@endsection