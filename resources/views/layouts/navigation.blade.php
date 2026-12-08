<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-8 w-auto fill-current text-indigo-600" />
                        <span class="font-bold text-gray-800 tracking-tight hidden xl:inline">KostHub</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:space-x-2 lg:space-x-3 sm:ms-6 h-full">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @can('room.view')
                        <x-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')" class="whitespace-nowrap">
                            {{ __('Kamar') }}
                        </x-nav-link>
                    @endcan

                    @canany(['contract.view', 'contract.view_own'])
                        <x-nav-link :href="route('contracts.index')" :active="request()->routeIs('contracts.*')" class="whitespace-nowrap">
                            {{ __('Kontrak') }}
                        </x-nav-link>
                    @endcanany

                    @can('meter.input')
                        <x-nav-link :href="route('meters.index')" :active="request()->routeIs('meters.*')" class="whitespace-nowrap">
                            {{ __('Meteran') }}
                        </x-nav-link>
                    @endcan

                    @canany(['invoice.view_all', 'invoice.view_own'])
                        <x-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')" class="whitespace-nowrap">
                            {{ __('Tagihan') }}
                        </x-nav-link>
                    @endcanany

                    @canany(['ticket.view_all', 'ticket.create'])
                        <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')" class="whitespace-nowrap">
                            {{ __('Komplain') }}
                        </x-nav-link>
                    @endcanany

                    @can('report.financial')
                        <x-nav-link :href="route('reports.financial')" :active="request()->routeIs('reports.*')" class="whitespace-nowrap">
                            {{ __('Laporan') }}
                        </x-nav-link>
                    @endcan

                    @canany(['setting.manage', 'facility.manage', 'role.manage'])
                        <div class="relative flex items-center h-full">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button type="button" class="inline-flex items-center gap-1 px-2 pt-1 border-b-2 text-sm font-medium leading-5 whitespace-nowrap transition duration-150 ease-in-out {{ request()->routeIs('settings.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                        <span>Pengaturan</span>
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    @can('setting.manage')
                                        <x-dropdown-link :href="route('settings.property.edit')">
                                            {{ __('Tarif & Properti') }}
                                        </x-dropdown-link>
                                    @endcan

                                    @can('facility.manage')
                                        <x-dropdown-link :href="route('settings.facilities.index')">
                                            {{ __('Fasilitas Kamar') }}
                                        </x-dropdown-link>
                                    @endcan

                                    @can('role.manage')
                                        <x-dropdown-link :href="route('settings.permissions.index')">
                                            {{ __('Hak Akses Role') }}
                                        </x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endcanany
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-4 shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-1.5 border border-gray-200 text-sm leading-4 font-medium rounded-lg text-gray-700 bg-gray-50/70 hover:bg-gray-100 focus:outline-none transition ease-in-out duration-150 whitespace-nowrap">
                            <span>{{ Str::before(Auth::user()->name, ' (') }}</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-indigo-100 text-indigo-700">
                                {{ Auth::user()->getRoleNames()->first() }}
                            </span>
                            <svg class="fill-current h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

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

            <!-- Hamburger -->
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

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @can('room.view')
                <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')">
                    {{ __('Kamar') }}
                </x-responsive-nav-link>
            @endcan

            @canany(['contract.view', 'contract.view_own'])
                <x-responsive-nav-link :href="route('contracts.index')" :active="request()->routeIs('contracts.*')">
                    {{ __('Kontrak') }}
                </x-responsive-nav-link>
            @endcanany

            @can('meter.input')
                <x-responsive-nav-link :href="route('meters.index')" :active="request()->routeIs('meters.*')">
                    {{ __('Meteran') }}
                </x-responsive-nav-link>
            @endcanany

            @canany(['invoice.view_all', 'invoice.view_own'])
                <x-responsive-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')">
                    {{ __('Tagihan') }}
                </x-responsive-nav-link>
            @endcanany

            @canany(['ticket.view_all', 'ticket.create'])
                <x-responsive-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')">
                    {{ __('Komplain') }}
                </x-responsive-nav-link>
            @endcanany

            @can('report.financial')
                <x-responsive-nav-link :href="route('reports.financial')" :active="request()->routeIs('reports.*')">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
            @endcan

            @can('setting.manage')
                <x-responsive-nav-link :href="route('settings.property.edit')" :active="request()->routeIs('settings.property.*')">
                    {{ __('Tarif & Properti') }}
                </x-responsive-nav-link>
            @endcan

            @can('facility.manage')
                <x-responsive-nav-link :href="route('settings.facilities.index')" :active="request()->routeIs('settings.facilities.*')">
                    {{ __('Fasilitas Kamar') }}
                </x-responsive-nav-link>
            @endcan

            @can('role.manage')
                <x-responsive-nav-link :href="route('settings.permissions.index')" :active="request()->routeIs('settings.permissions.*')">
                    {{ __('Hak Akses Role') }}
                </x-responsive-nav-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">
                    {{ Str::before(Auth::user()->name, ' (') }}
                    <span class="ms-1 px-2 py-0.5 text-[10px] font-semibold uppercase rounded bg-indigo-50 text-indigo-700">
                        {{ Auth::user()->getRoleNames()->first() }}
                    </span>
                </div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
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
    </div>
</nav>