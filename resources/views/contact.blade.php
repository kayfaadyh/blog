@extends('layouts.app')

@section('title', 'Kontak - Kayfa Dyah Wulandari')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm p-6 border border-slate-200">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">Hubungi Saya</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold mb-1">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="subject" class="block text-sm font-semibold mb-1">Subjek</label>
            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            @error('subject')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="message" class="block text-sm font-semibold mb-1">Pesan</label>
            <textarea name="message" id="message" rows="5" class="w-full border border-slate-300 rounded-lg px-3 py-2">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium">
            Kirim Pesan
        </button>
    </form>
</div>
@endsection