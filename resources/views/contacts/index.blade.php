@extends('layouts.app')

@section('content')
<div class="space-y-6 my-auto w-full">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl sm:text-4xl font-bold text-black">Pesan Masuk (Contacts)</h1>
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-[#040084] hover:underline">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-6 bg-white border border-black rounded-2xl space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-100 text-slate-900 border-b border-slate-200">
                    <tr>
                        <th class="p-3">Status</th>
                        <th class="p-3">Pengirim</th>
                        <th class="p-3">Subjek</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contacts as $contact)
                        <tr class="border-b border-slate-100 {{ !$contact->is_read ? 'bg-blue-50/50 font-semibold' : '' }}">
                            <td class="p-3">
                                @if ($contact->is_read)
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-700">
                                        Read
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                        Unread
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-black">
                                <div>{{ $contact->name }}</div>
                                <div class="text-xs text-slate-500 font-normal">{{ $contact->email }}</div>
                            </td>
                            <td class="p-3">{{ $contact->subject ?? '(Tanpa Subjek)' }}</td>
                            <td class="p-3 text-slate-500">{{ $contact->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-3 text-right space-x-3">
                                <a href="{{ route('contacts.show', $contact) }}" class="text-[#040084] font-semibold hover:underline">
                                    Baca
                                </a>
                                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500">Belum ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
@endsection