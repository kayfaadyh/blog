@extends('layouts.app')

@section('content')
<div class="space-y-6 my-auto w-full">
    @if(session('success'))
        <div class="p-4 rounded-xl border border-black bg-[#040084]/10 text-[#040084] font-medium text-sm flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-[#040084] font-bold text-lg hover:text-black">&times;</button>
        </div>
    @endif

    <h1 class="text-4xl sm:text-5xl font-bold text-black">Dashboard</h1>

    {{-- Grid Card Statistik --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <x-stat-card label="Projects" :value="$totalProjects" color="text-[#040084]" />
        <x-stat-card label="Categories" :value="$totalCategories" color="text-green-600" />
        <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-purple-600" />
        <x-stat-card label="Skills" :value="$totalSkills" color="text-orange-600" />
        
        <x-stat-card label="Published" :value="$totalPublished" color="text-emerald-600" />
        <x-stat-card label="Draft" :value="$totalDraft" color="text-amber-600" />

        {{-- Card Messages (Latihan 4) --}}
        <a href="{{ route('contacts.index') }}" class="p-5 bg-white border border-black rounded-2xl flex flex-col justify-between hover:bg-slate-50 transition">
            <div class="flex items-center justify-between gap-2">
                <span class="text-sm font-medium text-slate-600">Messages</span>
                @if($unreadMessages > 0)
                    <span class="px-2 py-0.5 text-xs font-semibold bg-red-100 text-red-700 rounded-full">
                        {{ $unreadMessages }} Unread
                    </span>
                @endif
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-bold text-rose-600">{{ $totalMessages }}</span>
                <span class="text-xs font-semibold text-[#040084]">Lihat &rarr;</span>
            </div>
        </a>
    </div>

    {{-- Widget Admin: Status Cache & Queue (Latihan Mandiri Pertemuan 13) --}}
    @if(auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin'))
        @php
            $cacheItems = [
                'portfolio.featured'     => 'Dashboard & Featured Projects',
                'portfolio.skills'       => 'Skills',
                'portfolio.categories'   => 'Categories',
                'portfolio.technologies' => 'Technologies',
                'portfolio.experiences'  => 'Experiences',
                'portfolio.educations'   => 'Educations',
            ];
            $pendingJobs = \Illuminate\Support\Facades\DB::table('jobs')->count();
            $failedJobs  = \Illuminate\Support\Facades\DB::table('failed_jobs')->count();
        @endphp

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Widget Status Cache --}}
            <div class="p-6 bg-white border border-black rounded-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div>
                        <h2 class="text-xl font-bold text-black">Status Cache</h2>
                        <p class="text-xs text-slate-500">Status penyimpanan cache portofolio saat ini</p>
                    </div>
                    <form action="{{ route('admin.cache.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-[#040084] hover:bg-blue-900 text-white text-xs font-semibold rounded-xl transition shadow-sm">
                            Bersihkan Cache
                        </button>
                    </form>
                </div>

                <div class="space-y-2.5 text-sm">
                    @foreach($cacheItems as $key => $label)
                        @php $exists = \Illuminate\Support\Facades\Cache::has($key); @endphp
                        <div class="flex items-center justify-between py-1 border-b border-slate-100 last:border-0">
                            <div>
                                <span class="font-medium text-slate-800">{{ $label }}</span>
                                <span class="block text-xs text-slate-400">{{ $key }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $exists ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $exists ? 'Active (HIT)' : 'Empty (MISS)' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Widget Status Queue --}}
            <div class="p-6 bg-white border border-black rounded-2xl flex flex-col justify-between space-y-4">
                <div class="border-b border-slate-200 pb-3">
                    <h2 class="text-xl font-bold text-black">Status Queue Worker</h2>
                    <p class="text-xs text-slate-500">Antrean background job pengiriman notifikasi kontak</p>
                </div>

                <div class="grid grid-cols-2 gap-4 my-auto">
                    <div class="p-5 bg-amber-50 border border-amber-200 rounded-2xl text-center">
                        <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Pending Jobs</span>
                        <p class="text-4xl font-bold text-amber-900 mt-2">{{ $pendingJobs }}</p>
                        <span class="text-xs text-amber-700 mt-1 block">Menunggu worker</span>
                    </div>

                    <div class="p-5 bg-rose-50 border border-rose-200 rounded-2xl text-center">
                        <span class="text-xs font-semibold uppercase tracking-wider text-rose-800">Failed Jobs</span>
                        <p class="text-4xl font-bold text-rose-900 mt-2">{{ $failedJobs }}</p>
                        <span class="text-xs text-rose-700 mt-1 block">Gagal diproses</span>
                    </div>
                </div>

                <p class="text-xs text-slate-500 bg-slate-50 p-3 rounded-xl border border-slate-200">
                    Jalankan <code class="font-semibold text-slate-800">php artisan queue:work</code> di terminal terpisah untuk memproses antrean job.
                </p>
            </div>
        </div>
    @endif

    <div class="p-6 bg-white border border-black rounded-2xl space-y-4">
        <h2 class="text-xl font-bold text-black">Statistik Kategori</h2>
        <div class="flex gap-4 flex-wrap">
            @foreach($categoriesWithCount as $category)
                <div class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <span class="font-bold text-black">{{ $category->name }}</span>: 
                    <span class="text-[#040084] font-semibold">{{ $category->projects_count }} Project</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tabel 5 Project Terbaru --}}
    <div class="p-6 bg-white border border-black rounded-2xl space-y-4">
        <h2 class="text-xl font-bold text-black">Project Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-100 text-slate-900 border-b border-slate-200">
                    <tr>
                        <th class="p-3">Judul</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestProjects as $project)
                        <tr class="border-b border-slate-100">
                            <td class="p-3 font-medium text-black">{{ $project->title }}</td>
                            <td class="p-3">{{ $project->category->name ?? $project->category ?? '-' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $project->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </td>
                            <td class="p-3">{{ $project->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-slate-500">Belum ada proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection