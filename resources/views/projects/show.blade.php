@extends('layouts.app')

@section('title', $project->title . ' - Detail Proyek')

@section('content')
@php
    $isAdmin = auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin');
    $backUrl = $isAdmin ? route('post.projects.index') : route('projects.index');
    $categoryLabel = is_object($project->category)
        ? ($project->category->name ?? '-')
        : ($project->category ?? '-');
@endphp

<div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Tombol Kembali di Bagian Atas --}}
    <div class="mb-4">
        <a href="{{ $backUrl }}" class="inline-flex items-center text-sm text-slate-500 hover:text-slate-800 transition">
            &larr; Kembali ke daftar project
        </a>
    </div>

    {{-- Kartu Utama Detail Project --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 space-y-6">
        {{-- Judul, Kategori & Aksi Admin --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                    {{ $project->title }}
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kategori: {{ $categoryLabel }}
                </p>
            </div>

            @if($isAdmin)
                <div class="flex items-center gap-2 text-sm">
                    <a href="{{ route('post.projects.edit', $project->id) }}" class="text-[#040084] hover:underline font-medium">
                        Edit
                    </a>
                    <span class="text-slate-300">|</span>
                    <form id="delete-form-{{ $project->id }}" action="{{ route('post.projects.destroy', $project->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDelete()" class="text-red-600 hover:underline font-medium">
                            Delete
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Gambar Utama / Thumbnail --}}
        @if($project->thumbnail)
            <div class="pt-2 flex justify-center">
                <img src="{{ asset('storage/' . $project->thumbnail) }}"
                     alt="{{ $project->title }}"
                     class="w-full max-h-[480px] object-contain rounded-xl bg-slate-50">
            </div>
        @endif

        {{-- Tentang Project --}}
        <div class="pt-4">
            <h2 class="text-lg font-bold text-slate-900 mb-2">Tentang Project</h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                {{ $project->description }}
            </p>
        </div>

        {{-- Gallery (Grid 2 Kolom Polos seperti JagaSatwa) --}}
        @if($project->images && $project->images->count() > 0)
            <div class="pt-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Gallery</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($project->images as $img)
                        <div class="overflow-hidden">
                            <img src="{{ asset('storage/' . $img->image) }}"
                                 alt="{{ $img->caption ?: 'Gallery ' . $loop->iteration }}"
                                 class="w-full h-auto object-contain">
                        </div>
                    @endforeach
                </div>

                {{-- Kontrol Galeri Khusus Admin (Terpisah di Bawah Grid Foto) --}}
                @if($isAdmin)
                    <div class="mt-8 pt-6 border-t border-slate-200 space-y-4">
                        <h3 class="text-sm font-bold text-slate-800">Kelola Item Galeri (Admin)</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($project->images as $img)
                                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-slate-700 truncate">
                                            Foto #{{ $loop->iteration }}
                                        </span>
                                        <form action="{{ route('post.projects.gallery.destroy', [$project->id, $img->id]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus foto ini dari galeri?')" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-2.5 py-1 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Ganti Gambar --}}
                                    <form action="{{ route('post.projects.gallery.updateImage', [$project->id, $img->id]) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <input type="file" name="image" required class="w-full text-xs file:mr-1 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-700 cursor-pointer border border-slate-300 rounded-lg bg-white p-0.5">
                                        <button type="submit" class="bg-slate-800 hover:bg-black text-white text-xs font-medium px-2.5 py-1.5 rounded-lg transition whitespace-nowrap">
                                            Ganti
                                        </button>
                                    </form>
                                    @error('image')
                                        <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror

                                    {{-- Edit Caption --}}
                                    <form action="{{ route('post.projects.gallery.updateCaption', [$project->id, $img->id]) }}" method="POST" class="flex flex-col gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <label class="block text-xs font-semibold text-slate-700">Caption:</label>
                                        <input type="text" name="caption" value="{{ $img->caption }}" placeholder="Tulis caption..." class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5 bg-white focus:ring-[#040084] focus:border-[#040084]">
                                        <button type="submit" class="w-full bg-[#040084] hover:bg-blue-900 text-white text-xs font-semibold py-1.5 rounded-lg transition">
                                            Simpan Caption
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Form Upload Galeri Baru (Admin) --}}
        @if($isAdmin)
            <div class="pt-6 border-t border-slate-100">
                <div class="p-5 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                    <h3 class="font-bold text-base text-slate-900">Tambah Foto Galeri</h3>
                    <p class="text-xs text-slate-500">Maksimal 10 gambar per proyek. Lebar minimal 800px.</p>

                    <form action="{{ route('post.projects.gallery.store', $project->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3">
                        @csrf
                        <input type="file" name="images[]" multiple accept="image/*" class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#040084] file:text-white hover:file:bg-blue-900 cursor-pointer border border-slate-300 rounded-xl bg-white p-1">
                        <button type="submit" class="w-full sm:w-auto px-6 py-2 bg-[#040084] hover:bg-blue-900 text-white font-medium text-sm rounded-xl transition whitespace-nowrap">
                            Upload Galeri
                        </button>
                    </form>

                    @error('images')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    @error('images.*')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endif
    </div>
</div>

@if($isAdmin)
<script>
    function confirmDelete() {
        if (confirm('Apakah Anda yakin ingin menghapus proyek ini?')) {
            document.getElementById('delete-form-{{ $project->id }}').submit();
        }
    }
</script>
@endif
@endsection