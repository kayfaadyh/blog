@extends('layouts.app')

@section('title', 'Kontak - Kayfa Dyah Wulandari')

@section('content')
<style>
    .btn-navy-hover {
        background-color: #ffffff;
        color: #000000;
        transition: all 0.2s ease;
    }
    .btn-navy-hover:hover {
        background-color: #040084;
        color: #ffffff;
    }
</style>

<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">Hubungi Saya</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold mb-1">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#040084]">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#040084]">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="subject" class="block text-sm font-semibold mb-1">Subjek</label>
            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#040084]">
            @error('subject')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="message" class="block text-sm font-semibold mb-1">Pesan</label>
            <textarea name="message" id="message" rows="5" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#040084]">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-navy-hover px-6 py-2.5 font-semibold text-sm rounded-xl shadow-sm border border-gray-200">
            Kirim Pesan
        </button>
    </form>
</div>
@endsection