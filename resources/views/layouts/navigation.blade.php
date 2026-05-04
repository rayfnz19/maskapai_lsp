<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    @php
        $user = Auth::user();
        $role = $user->role ?? 'user';
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if($role === 'user')
                        <x-nav-link :href="route('my.bookings')" :active="request()->routeIs('my.bookings')">
                            Tiket Saya
                        </x-nav-link>
                    @endif

                    @if(in_array($role, ['staff', 'manager'], true))
                        <x-nav-link :href="route('airlines.index')" :active="request()->routeIs('airlines.*')">
                            Maskapai
                        </x-nav-link>
                        <x-nav-link :href="route('flights.index')" :active="request()->routeIs('flights.*')">
                            Jadwal
                        </x-nav-link>
                        <x-nav-link :href="route('admin.bookings.index')" :active="request()->routeIs('admin.bookings.*')">
                            Booking
                        </x-nav-link>
                        <x-nav-link :href="route('admin.midtrans.reports')" :active="request()->routeIs('admin.midtrans.reports')">
                            Midtrans
                        </x-nav-link>
                    @endif

                    @if(in_array($role, ['hrd', 'manager'], true))
                        <x-nav-link :href="route('hrd.index')" :active="request()->routeIs('hrd.*')">
                            Data Pegawai
                        </x-nav-link>
                    @endif

                    @if($role === 'manager')
                        <x-nav-link :href="route('manager.report')" :active="request()->routeIs('manager.report')">
                            Laporan
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-gray-200 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:text-gray-900 focus:outline-none transition ease-in-out duration-150">
                            <div class="text-left">
                                <p class="font-semibold">{{ $user->name }}</p>
                            </div>
                            <span class="mx-2 text-gray-300">|</span>
                            <span class="text-xs uppercase tracking-wide text-blue-600 font-bold">{{ $user->role }}</span>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-500">
                            {{ $user->email }}
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            Pengaturan Akun
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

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

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if($role === 'user')
                <x-responsive-nav-link :href="route('my.bookings')" :active="request()->routeIs('my.bookings')">
                    Tiket Saya
                </x-responsive-nav-link>
            @endif

            @if(in_array($role, ['staff', 'manager'], true))
                <x-responsive-nav-link :href="route('airlines.index')" :active="request()->routeIs('airlines.*')">Maskapai</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('flights.index')" :active="request()->routeIs('flights.*')">Jadwal</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.bookings.index')" :active="request()->routeIs('admin.bookings.*')">Booking</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.midtrans.reports')" :active="request()->routeIs('admin.midtrans.reports')">Midtrans</x-responsive-nav-link>
            @endif

            @if(in_array($role, ['hrd', 'manager'], true))
                <x-responsive-nav-link :href="route('hrd.index')" :active="request()->routeIs('hrd.*')">Data Pegawai</x-responsive-nav-link>
            @endif

            @if($role === 'manager')
                <x-responsive-nav-link :href="route('manager.report')" :active="request()->routeIs('manager.report')">Laporan</x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ $user->name }} <span class="text-xs uppercase text-blue-600">({{ $user->role }})</span></div>
                <div class="font-medium text-sm text-gray-500">{{ $user->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Pengaturan Akun</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
