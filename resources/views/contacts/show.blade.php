@extends('layouts.app')

@section('title', 'Detail Pesan - Kayfa Dyah Wulandari')

@section('content')
    <div class="space-y-6 my-auto w-full">
        {{-- Header Sejajar dengan Lebar Card (Sama seperti Pesan Masuk) --}}
        <div class="flex justify-between items-center">
            <h1 class="text-3xl sm:text-4xl font-bold text-black">Detail Pesan</h1>

            <a href="{{ route('contacts.index') }}" class="text-sm font-semibold text-[#040084] hover:underline">
                &larr; Kembali ke Daftar Pesan
            </a>
        </div>

        {{-- Card Detail Pesan Full Width --}}
        <div class="p-6 sm:p-8 rounded-2xl border border-black bg-white space-y-6">
            {{-- Info Subjek, Pengirim, & Tanggal --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 border-b border-slate-200 pb-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-black">{{ $contact->subject }}</h2>
                    <p class="text-sm text-slate-600">
                        Dari: <span class="font-semibold text-slate-900">{{ $contact->name }}</span>
                        (<a href="mailto:{{ $contact->email }}" class="text-[#040084] hover:underline">{{ $contact->email }}</a>)
                    </p>
                </div>

                <span class="text-xs text-slate-500 whitespace-nowrap">
                    {{ $contact->created_at ? $contact->created_at->format('d M Y, H:i') : '-' }}
                </span>
            </div>

            {{-- Isi Pesan --}}
            <div class="text-slate-800 text-sm sm:text-base leading-relaxed whitespace-pre-line min-h-[100px]">
                {{ $contact->message }}
            </div>

            {{-- Tombol Hapus Pesan --}}
            <div class="pt-4 border-t border-slate-200 flex justify-end">
                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                        Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection