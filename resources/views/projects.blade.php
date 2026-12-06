@extends('layouts.app')

@section('title', 'Projects - Kayfa Dyah Wulandari')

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

    @php
        $isAdmin = auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin');
    @endphp

    <div class="space-y-6 my-auto w-full">

        @if(session('success'))
            <div class="p-4 rounded-xl border border-black bg-[#040084]/10 text-[#040084] font-medium text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-[#040084] font-bold text-lg hover:text-black">&times;</button>
            </div>
        @endif

        <div class="flex justify-between items-center">
            <h1 class="text-4xl sm:text-5xl font-bold text-black">Projects</h1>

            @if($isAdmin)
                <div class="flex items-center gap-3">
                    <a href="{{ route('post.projects.create') }}" class="btn-navy-hover px-5 py-2.5 font-semibold text-sm rounded-xl shadow-sm border border-gray-200 inline-block">
                        Tambah Proyek Baru
                    </a>

                    <a href="{{ route('projects.trash') }}" class="btn-navy-hover px-5 py-2.5 font-semibold text-sm rounded-xl shadow-sm border border-gray-200 inline-block">
                        Trash
                    </a>
                </div>
            @endif
        </div>

        {{-- Form Filter, Search, Kategori, Technology, Status & Sorting --}}
        <form method="GET" action="{{ url()->current() }}" class="flex flex-col sm:flex-row flex-wrap gap-3 items-center">
            <select name="per_page" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5 per halaman</option>
                <option value="10" {{ request('per_page') == 10 || !request('per_page') ? 'selected' : '' }}>10 per halaman</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
            </select>

            {{-- Filter Kategori --}}
            <select name="category" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" {{ request('category') === $c->slug ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

            {{-- Filter Technology --}}
            <select name="technology" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="">Semua Teknologi</option>
                @foreach ($technologies as $tech)
                    <option value="{{ $tech->slug ?? $tech->id }}" {{ request('technology') == ($tech->slug ?? $tech->id) ? 'selected' : '' }}>
                        {{ $tech->name }}
                    </option>
                @endforeach
            </select>

            {{-- Filter Status (Khusus Admin) --}}
            @if($isAdmin)
                <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#040084]">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            @endif

            {{-- Sorting (termasuk project_date) --}}
            <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="">Terbaru (Dibuat)</option>
                <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama (Dibuat)</option>
                <option value="date_desc" {{ request('sort') === 'date_desc' ? 'selected' : '' }}>Tanggal Proyek Terbaru</option>
                <option value="date_asc" {{ request('sort') === 'date_asc' ? 'selected' : '' }}>Tanggal Proyek Terlama</option>
                <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>A - Z</option>
            </select>

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau deskripsi proyek..." class="w-full sm:flex-1 min-w-[200px] px-4 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#040084]" />

            <button type="submit" class="btn-navy-hover w-full sm:w-auto px-6 py-2 font-semibold text-sm rounded-xl shadow-sm border border-gray-200">
                Cari
            </button>

            @if(request()->hasAny(['search', 'category', 'technology', 'status', 'sort']))
                <a href="{{ url()->current() }}" class="w-full sm:w-auto text-center px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 font-medium text-sm rounded-xl transition">
                    Reset
                </a>
            @endif
        </form>

        {{-- Info Jumlah Hasil Ditemukan --}}
        <p class="text-sm font-medium text-slate-800">
            {{ $projects->total() }} hasil ditemukan
        </p>

        <div class="grid md:grid-cols-2 gap-6">
            @forelse ($projects as $index => $project)
                <div class="p-6 rounded-2xl border border-black bg-white flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        @if($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover rounded-xl mb-3">
                        @endif

                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                                    #{{ $projects->firstItem() + $index }}
                                </span>

                                @if($isAdmin)
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ strtolower($project->status) === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ucfirst($project->status ?? 'Draft') }}
                                    </span>
                                @endif
                            </div>

                            <span class="text-base font-normal text-[#040084]">
                                {{ $project->category->name ?? $project->category ?? 'Web Application' }}
                            </span>
                        </div>

                        <h2 class="text-2xl font-bold text-black">{{ $project->title }}</h2>

                        @if($project->project_date)
                            <p class="text-xs text-slate-500">
                                Tanggal Proyek: {{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}
                            </p>
                        @endif

                        <p class="text-slate-800 text-sm font-normal leading-relaxed">
                            {{ $project->description }}
                        </p>
                    </div>

                    <div class="flex justify-between items-end pt-4">
                        <div class="flex flex-wrap gap-1.5">
                            @forelse ($project->technologies as $tech)
                                <span class="text-xs font-semibold text-white bg-[#040084] px-3 py-1.5 rounded-full">
                                    {{ $tech->name }}
                                </span>
                            @empty
                                <span class="text-xs font-semibold text-white bg-[#040084] px-3 py-1.5 rounded-full">
                                    {{ $project->technology ?? 'Laravel' }}
                                </span>
                            @endforelse
                        </div>

                        <a href="{{ route('projects.show', $project->id) }}" class="text-xs font-normal text-black hover:underline">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-10 border border-dashed border-slate-300 rounded-xl">
                    <p class="text-slate-500 font-medium">Tidak ada proyek yang sesuai dengan filter atau pencarian.</p>
                </div>
            @endforelse
        </div>

        <div class="space-y-2 pt-4">
            <div class="text-sm text-slate-600">
                Halaman : {{ $projects->currentPage() }} <br>
                Jumlah Data : {{ $projects->total() }} <br>
                Data Per Halaman : {{ $projects->perPage() }}
            </div>

            <div class="mt-4">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
@endsection