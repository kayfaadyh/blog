@extends('layouts.app')

@section('title', 'Profile - Kayfa Dyah Wulandari')

@section('content')
<div class="space-y-6 my-auto w-full">
    <h1 class="text-3xl sm:text-4xl font-bold text-black">Profile</h1>

    {{-- Card 1: Profile Information & Foto Profil --}}
    <div class="p-6 sm:p-8 bg-white rounded-2xl shadow-sm space-y-8">
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>

        <hr class="border-slate-100">

        {{-- Bagian Foto Profil --}}
        <div class="max-w-xl space-y-4">
            <header>
                <h2 class="text-lg font-medium text-gray-900">Foto Profil</h2>
                <p class="mt-1 text-sm text-gray-600">Ukuran minimal 200 &times; 200 piksel.</p>
            </header>

            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Foto Profil" class="w-24 h-24 rounded-full object-cover border border-slate-200">
            @endif

            <form method="post" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="avatar" class="block text-sm font-medium text-gray-700 mb-1">Pilih foto</label>
                    <input id="avatar" name="avatar" type="file" accept="image/*" required
                           class="block w-full text-sm text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-slate-300 file:text-sm file:font-medium file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100">
                    @error('avatar')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-4 py-2 bg-[#4F46E5] hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                        Simpan Foto
                    </button>

                    @if (session('status') === 'avatar-updated')
                        <p class="text-sm text-emerald-600 font-medium">Foto profil berhasil disimpan.</p>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Card 2: Update Password --}}
    <div class="p-6 sm:p-8 bg-white rounded-2xl shadow-sm">
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    {{-- Card 3: Delete Account --}}
    <div class="p-6 sm:p-8 bg-white rounded-2xl shadow-sm">
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection