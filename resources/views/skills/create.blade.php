@extends('layouts.app')

@section('title', 'Tambah Skill - Kayfa Dyah Wulandari')

@section('content')
<style>
    .btn-navy-hover {
        background-color: #ffffff !important;
        color: #000000 !important;
        transition: all 0.2s ease;
    }
    .btn-navy-hover:hover {
        background-color: #040084 !important;
        color: #ffffff !important;
    }
</style>

<div class="w-full max-w-2xl my-auto space-y-6">
    <h1 class="text-4xl sm:text-5xl font-bold text-black">Tambah Skill Baru</h1>

    <form action="{{ route('post.skills.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="space-y-1">
            <label for="name" class="block text-xl font-normal text-black">Nama Skill</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Laravel, Kotlin, Figma" required
                class="w-full p-3 border border-black rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-black">
            @error('name')
                <p class="text-red-600 text-xs font-medium pt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1">
            <label for="percentage" class="block text-xl font-normal text-black">Persentase (%)</label>
            <input type="number" id="percentage" name="percentage" value="{{ old('percentage', 80) }}" min="0" max="100" required
                class="w-full p-3 border border-black rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-black">
            @error('percentage')
                <p class="text-red-600 text-xs font-medium pt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <button type="submit"
                class="btn-navy-hover px-6 py-2 font-semibold text-sm rounded-xl shadow-sm border border-gray-200">
                Simpan Skill
            </button>
            <a href="{{ route('post.skills.index') }}"
                class="btn-navy-hover px-6 py-2 font-semibold text-sm rounded-xl shadow-sm border border-gray-200 no-underline inline-block">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection