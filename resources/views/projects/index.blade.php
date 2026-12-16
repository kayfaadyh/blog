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
        .project-card-hover {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .project-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.12), 0 4px 10px -4px rgba(15, 23, 42, 0.06);
            border-color: #cbd5e1;
        }
        .project-card-hover .project-card-title {
            transition: color 0.25s ease;
        }
        .project-card-hover:hover .project-card-title {
            color: #040084;
        }
    </style>

    @php
        $isAdmin = auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin');
    @endphp

    <div class="space-y-6 my-auto w-full">

        @if(session('success'))
            <div class="p-4 rounded-xl border border-slate-200 bg-[#040084]/10 text-[#040084] font-medium text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-[#040084] font-bold text-lg hover:text-black">&times;</button>
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Portofolio</p>
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-1">Projects</h1>
            </div>

            @if($isAdmin)
                <div class="flex items-center gap-3">
                    <a href="{{ route('post.projects.create') }}" class="btn-navy-hover px-5 py-2.5 font-semibold text-sm rounded-xl shadow-xs border border-slate-200 inline-block">
                        Tambah Proyek Baru
                    </a>

                    <a href="{{ route('projects.trash') }}" class="btn-navy-hover px-5 py-2.5 font-semibold text-sm rounded-xl shadow-xs border border-slate-200 inline-block">
                        Trash
                    </a>
                </div>
            @endif
        </div>

        {{-- Form Filter, Search, Kategori, Technology, Status & Sorting --}}
        <form method="GET" action="{{ url()->current() }}" class="flex flex-col sm:flex-row flex-wrap gap-3 items-center">
            <select name="per_page" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-200 rounded-xl text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5 per halaman</option>
                <option value="10" {{ request('per_page') == 10 || !request('per_page') ? 'selected' : '' }}>10 per halaman</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
            </select>

            {{-- Filter Kategori --}}
            <select name="category" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-200 rounded-xl text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    @php $catVal = $c->slug ?: $c->name; @endphp
                    <option value="{{ $catVal }}" {{ request('category') == $catVal ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

            {{-- Filter Technology --}}
            <select name="technology" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-200 rounded-xl text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="">Semua Teknologi</option>
                @foreach ($technologies as $tech)
                    @php $techVal = $tech->slug ?: $tech->id; @endphp
                    <option value="{{ $techVal }}" {{ request('technology') == $techVal ? 'selected' : '' }}>
                        {{ $tech->name }}
                    </option>
                @endforeach
            </select>

            {{-- Filter Status (Khusus Admin) --}}
            @if($isAdmin)
                <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-200 rounded-xl text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#040084]">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            @endif

            {{-- Sorting (termasuk project_date) --}}
            <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto pl-4 pr-10 py-2 border border-slate-200 rounded-xl text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#040084]">
                <option value="">Terbaru (Dibuat)</option>
                <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama (Dibuat)</option>
                <option value="date_desc" {{ request('sort') === 'date_desc' ? 'selected' : '' }}>Tanggal Proyek Terbaru</option>
                <option value="date_asc" {{ request('sort') === 'date_asc' ? 'selected' : '' }}>Tanggal Proyek Terlama</option>
                <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>A - Z</option>
            </select>

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau deskripsi proyek..." class="w-full sm:flex-1 min-w-[200px] px-4 py-2 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#040084]" />

            <button type="submit" class="btn-navy-hover w-full sm:w-auto px-6 py-2 font-semibold text-sm rounded-xl shadow-xs border border-slate-200">
                Cari
            </button>

            @if(request()->hasAny(['search', 'category', 'technology', 'status', 'sort']))
                <a href="{{ url()->current() }}" class="btn-navy-hover w-full sm:w-auto text-center px-6 py-2 font-semibold text-sm rounded-xl shadow-xs border border-slate-200 inline-block">
                    Reset
                </a>
            @endif
        </form>

        {{-- Info Jumlah Hasil Ditemukan --}}
        <p class="text-xs font-medium text-slate-500">
            {{ $projects->total() }} hasil ditemukan
        </p>

        {{-- Grid Card Project --}}
        <div class="grid md:grid-cols-2 gap-6">
            @forelse ($projects as $project)
                @php
                    $dateLabel = $project->project_date
                        ? \Carbon\Carbon::parse($project->project_date)->translatedFormat('d F Y')
                        : ($project->created_at ? \Carbon\Carbon::parse($project->created_at)->translatedFormat('d F Y') : '');
                    $categoryLabel = $project->category->name ?? $project->category ?? '';
                @endphp

                <a href="{{ route('projects.show', $project->id) }}"
                   class="project-card-hover group block rounded-2xl border border-slate-200 bg-white overflow-hidden">
                    {{-- Bagian Gambar / Placeholder Thumbnail --}}
                    <div class="w-full h-56 bg-slate-100 flex items-center justify-center overflow-hidden">
                        @if($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                 alt="{{ $project->title }}"
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                        @else
                            <span class="text-xs text-slate-400">Thumbnail belum tersedia</span>
                        @endif
                    </div>

                    {{-- Konten Kartu --}}
                    <div class="p-6 space-y-2">
                        <div class="flex items-baseline justify-between gap-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <h2 class="project-card-title text-lg font-bold text-slate-900 truncate">
                                    {{ $project->title }}
                                </h2>

                                @if($isAdmin)
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full shrink-0 {{ strtolower($project->status) === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ucfirst($project->status ?? 'Draft') }}
                                    </span>
                                @endif
                            </div>

                            @if($dateLabel)
                                <span class="text-xs text-slate-400 shrink-0">
                                    {{ $dateLabel }}
                                </span>
                            @endif
                        </div>

                        @if($categoryLabel)
                            <p class="text-xs text-slate-400">
                                {{ $categoryLabel }}
                            </p>
                        @endif

                        @if($project->description)
                            <p class="text-sm text-slate-500 pt-1 line-clamp-2 leading-relaxed">
                                {{ $project->description }}
                            </p>
                        @endif
                    </div>
                </a>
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