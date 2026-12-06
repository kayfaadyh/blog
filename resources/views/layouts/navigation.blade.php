<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    @php
        $isAdmin = auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin');
        $unreadMessagesCount = $isAdmin ? \App\Models\Contact::where('is_read', false)->count() : 0;
    @endphp

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex justify-between w-full">
                <!-- Brand / Logo Nama (Kayfa Dyah) -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('projects.index') }}" class="text-2xl font-bold text-black no-underline">
                        Kayfa Dyah
                    </a>
                </div>

                <!-- Navigation Links (Home, About, Education, Projects, Post, Contact / Pesan Masuk) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('Home') }}
                    </x-nav-link>

                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        {{ __('About') }}
                    </x-nav-link>

                    <x-nav-link :href="route('education')" :active="request()->routeIs('education')">
                        {{ __('Education') }}
                    </x-nav-link>

                    {{-- Menu Projects & Post --}}
                    @if($isAdmin)
                        <x-nav-link :href="route('post.projects.index')" :active="request()->routeIs('post.projects.*') || request()->routeIs('projects.index')">
                            {{ __('Projects') }}
                        </x-nav-link>

                        {{-- Menu Post (Dashboard Statistik) khusus Admin --}}
                        <x-nav-link :href="route('post.dashboard.index')" :active="request()->routeIs('post.dashboard.*')">
                            {{ __('Post') }}
                        </x-nav-link>

                        {{-- Menu Pesan Masuk khusus Admin (Angka polos di pojok kanan atas) --}}
                        <x-nav-link :href="route('contacts.index')" :active="request()->routeIs('contacts.*')">
                            <span class="relative inline-block">
                                {{ __('Pesan Masuk') }}
                                @if($unreadMessagesCount > 0)
                                    <span class="absolute -top-2 -right-3 text-[11px] font-bold text-red-600 leading-none">
                                        {{ $unreadMessagesCount }}
                                    </span>
                                @endif
                            </span>
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.index')">
                            {{ __('Projects') }}
                        </x-nav-link>

                        {{-- Menu Contact khusus Public / User Biasa --}}
                        <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                            {{ __('Contact') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown (Profile & Logout) -->
            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.saya')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            {{-- Menu khusus untuk role admin --}}
                            @if($isAdmin)
                                <x-dropdown-link :href="route('post.dashboard.index')">
                                    {{ __('Dashboard') }}
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('post.skills.index')">
                                    {{ __('Manage Skills') }}
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('contacts.index')" class="flex items-center justify-between">
                                    <span>{{ __('Pesan Masuk') }}</span>
                                    @if($unreadMessagesCount > 0)
                                        <span class="text-xs font-bold text-red-600">
                                            {{ $unreadMessagesCount }}
                                        </span>
                                    @endif
                                </x-dropdown-link>
                            @endif

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @else
                {{-- Tombol Login untuk User Biasa / Guest --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 font-medium hover:underline">Log in</a>
                </div>
            @endauth

            <!-- Hamburger Button (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Tampilan Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                {{ __('About') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('education')" :active="request()->routeIs('education')">
                {{ __('Education') }}
            </x-responsive-nav-link>

            @if($isAdmin)
                <x-responsive-nav-link :href="route('post.projects.index')" :active="request()->routeIs('post.projects.*')">
                    {{ __('Projects') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('post.dashboard.index')" :active="request()->routeIs('post.dashboard.*')">
                    {{ __('Post') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('contacts.index')" :active="request()->routeIs('contacts.*')" class="flex items-center justify-between">
                    <span>{{ __('Pesan Masuk') }}</span>
                    @if($unreadMessagesCount > 0)
                        <span class="text-xs font-bold text-red-600">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.index')">
                    {{ __('Projects') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                    {{ __('Contact') }}
                </x-responsive-nav-link>
            @endif
        </div>

        @auth
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.saya')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    @if($isAdmin)
                        <x-responsive-nav-link :href="route('post.dashboard.index')">
                            {{ __('Dashboard') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('post.skills.index')">
                            {{ __('Manage Skills') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('contacts.index')">
                            {{ __('Pesan Masuk') }}
                        </x-responsive-nav-link>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-1 border-t border-gray-200 px-4">
                <a href="{{ route('login') }}" class="block text-base font-medium text-gray-500">Log in</a>
            </div>
        @endauth
    </div>
</nav>