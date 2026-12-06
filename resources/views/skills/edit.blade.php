@extends('layouts.app')

@section('title', 'Edit Skill - Kayfa Dyah Wulandari')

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
    .btn-danger-hover {
        background-color: #ffffff !important;
        color: #dc2626 !important;
        transition: all 0.2s ease;
    }
    .btn-danger-hover:hover {
        background-color: #dc2626 !important;
        color: #ffffff !important;
    }
</style>

<div class="w-full max-w-2xl my-auto space-y-6">
    <h1 class="text-4xl sm:text-5xl font-bold text-black">Edit Skill</h1>

    {{-- Form Update Skill --}}
    <form action="{{ route('post.skills.update', $skill->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="space-y-1">
            <label for="name" class="block text-xl font-normal text-black">Nama Skill</label>
            <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" required
                class="w-full p-3 border border-black rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-black">
            @error('name')
                <p class="text-red-600 text-xs font-medium pt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1">
            <label for="percentage" class="block text-xl font-normal text-black">Persentase (%)</label>
            <input type="number" id="percentage" name="percentage" value="{{ old('percentage', $skill->percentage ?? 80) }}" min="0" max="100" required
                class="w-full p-3 border border-black rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-black">
            @error('percentage')
                <p class="text-red-600 text-xs font-medium pt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-between items-center pt-4">
            {{-- Tombol Hapus (terhubung ke form terpisah di bawah) --}}
            <button type="submit" form="delete-skill-form"
                class="btn-danger-hover px-6 py-2 font-semibold text-sm rounded-xl shadow-sm border border-gray-200">
                Hapus Skill
            </button>

            <div class="flex gap-3">
                <button type="submit"
                    class="btn-navy-hover px-6 py-2 font-semibold text-sm rounded-xl shadow-sm border border-gray-200">
                    Simpan Perubahan
                </button>
                <a href="{{ route('post.skills.index') }}"
                    class="btn-navy-hover px-6 py-2 font-semibold text-sm rounded-xl shadow-sm border border-gray-200 no-underline inline-block">
                    Batal
                </a>
            </div>
        </div>
    </form>

    {{-- Form Terpisah untuk Hapus Skill --}}
    <form id="delete-skill-form" action="{{ route('post.skills.destroy', $skill->id) }}" method="POST"
        onsubmit="return confirm('Yakin ingin menghapus skill ini?')" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection