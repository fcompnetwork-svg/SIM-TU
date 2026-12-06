@extends('layouts.kiosk')

@section('title', 'Kunci Kios Buku Tamu')

@section('content')
    <div class="max-w-md mx-auto mt-10 bg-white rounded-2xl shadow-2xl overflow-hidden border border-blue-100">
        <div class="bg-blue-900 px-6 py-5 text-white text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-blue-700 flex items-center justify-center mb-2">
                <i data-lucide="lock" class="w-6 h-6 text-white"></i>
            </div>
            <h1 class="text-lg font-bold">Mode Kios Terkunci</h1>
            <p class="text-xs text-blue-200 mt-1">Masukkan PIN Kios untuk mengaktifkan tablet resepsionis.</p>
        </div>

        <form method="POST" action="{{ route('buku-tamu.unlock') }}" class="p-6 space-y-4">
            @csrf
            @if($errors->any())
                <div class="px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="pin" class="block text-sm font-medium text-slate-700 mb-1">PIN Kios</label>
                <input type="password" id="pin" name="pin" required autofocus
                       placeholder="••••••"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-center text-lg tracking-widest focus:border-blue-700 outline-none">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm transition">
                Buka Mode Kios
            </button>
        </form>
    </div>
@endsection

