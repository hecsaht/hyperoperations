<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <style>
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] > summary .chevron { transform: rotate(180deg); }
    </style>

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                @php
                    $usersActive = request()->routeIs('users.*', 'roles.*');
                    $rrhhActive = request()->routeIs('salary.*', 'expenses.*');
                    $reportsActive = request()->routeIs('reports.*');
                    $configActive = request()->routeIs('inflation.*', 'payment-methods.*');
                @endphp

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('organizations.index')" :active="request()->routeIs('organizations.*')">
                        {{ __('Organizaciones') }}
                    </x-nav-link>

                    <!-- Usuarios (dropdown con Usuarios y Roles) -->
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none {{ $usersActive ? 'border-indigo-400 text-gray-900 focus:border-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300' }}">
                                <div>{{ __('Usuarios') }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                                {{ __('Listado de Usuarios') }}
                            </x-dropdown-link>
                            @can('assign permissions')
                                <x-dropdown-link :href="route('roles.index')" :active="request()->routeIs('roles.*')">
                                    {{ __('Roles') }}
                                </x-dropdown-link>
                            @endcan
                        </x-slot>
                    </x-dropdown>

                    @can('view salary')
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none {{ $rrhhActive ? 'border-indigo-400 text-gray-900 focus:border-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300' }}">
                                    <div>{{ __('RRHH') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('salary.index')" :active="request()->routeIs('salary.*')">
                                    {{ __('Salarios') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('expenses.index')" :active="request()->routeIs('expenses.*')">
                                    {{ __('Gastos') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    @endcan

                    @can('view reports')
                        <x-dropdown align="left" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none {{ $reportsActive ? 'border-indigo-400 text-gray-900 focus:border-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300' }}">
                                    <div>{{ __('Reportes') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('reports.tickets-by-organization')" :active="request()->routeIs('reports.tickets-by-organization')">
                                    {{ __('Tickets por Organización') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('reports.tickets-by-staff')" :active="request()->routeIs('reports.tickets-by-staff')">
                                    {{ __('Tickets por Miembro') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('reports.time-by-staff')" :active="request()->routeIs('reports.time-by-staff')">
                                    {{ __('Tiempos por Miembro') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('reports.time-by-organization')" :active="request()->routeIs('reports.time-by-organization')">
                                    {{ __('Tiempos por Organización') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('reports.finanzas')" :active="request()->routeIs('reports.finanzas')">
                                    {{ __('Finanzas') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    @endcan

                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none {{ $configActive ? 'border-indigo-400 text-gray-900 focus:border-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300' }}">
                                <div>{{ __('Configuración') }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @can('view inflation')
                                <x-dropdown-link :href="route('inflation.index')" :active="request()->routeIs('inflation.*')">
                                    {{ __('Inflación') }}
                                </x-dropdown-link>
                            @endcan
                            @can('view payment methods')
                                <x-dropdown-link :href="route('payment-methods.index')" :active="request()->routeIs('payment-methods.*')">
                                    {{ __('Medios de Pago') }}
                                </x-dropdown-link>
                            @endcan
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Settings Dropdown (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:text-gray-700 transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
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

    <!-- Responsive Navigation Menu (Móvil) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('organizations.index')" :active="request()->routeIs('organizations.*')">
                {{ __('Organizaciones') }}
            </x-responsive-nav-link>

            <!-- Usuarios (submenú móvil) -->
            <details class="group" {{ $usersActive ? 'open' : '' }}>
                <summary class="flex items-center justify-between px-4 py-2 text-base font-medium text-gray-800 hover:bg-gray-50 cursor-pointer">
                    <span>{{ __('Usuarios') }}</span>
                    <svg class="chevron h-5 w-5 text-gray-500 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <div class="pl-4">
                    <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        {{ __('Listado de Usuarios') }}
                    </x-responsive-nav-link>
                    @can('assign permissions')
                        <x-responsive-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.*')">
                            {{ __('Roles') }}
                        </x-responsive-nav-link>
                    @endcan
                </div>
            </details>

            @can('view salary')
                <details class="group" {{ $rrhhActive ? 'open' : '' }}>
                    <summary class="flex items-center justify-between px-4 py-2 text-base font-medium text-gray-800 hover:bg-gray-50 cursor-pointer">
                        <span>{{ __('RRHH') }}</span>
                        <svg class="chevron h-5 w-5 text-gray-500 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="pl-4">
                        <x-responsive-nav-link :href="route('salary.index')" :active="request()->routeIs('salary.*')">
                            {{ __('Salarios') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('expenses.index')" :active="request()->routeIs('expenses.*')">
                            {{ __('Gastos') }}
                        </x-responsive-nav-link>
                    </div>
                </details>
            @endcan

            @can('view reports')
                <details class="group" {{ $reportsActive ? 'open' : '' }}>
                    <summary class="flex items-center justify-between px-4 py-2 text-base font-medium text-gray-800 hover:bg-gray-50 cursor-pointer">
                        <span>{{ __('Reportes') }}</span>
                        <svg class="chevron h-5 w-5 text-gray-500 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="pl-4">
                        <x-responsive-nav-link :href="route('reports.tickets-by-organization')" :active="request()->routeIs('reports.tickets-by-organization')">
                            {{ __('Tickets por Organización') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('reports.tickets-by-staff')" :active="request()->routeIs('reports.tickets-by-staff')">
                            {{ __('Tickets por Miembro') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('reports.time-by-staff')" :active="request()->routeIs('reports.time-by-staff')">
                            {{ __('Tiempos por Miembro') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('reports.time-by-organization')" :active="request()->routeIs('reports.time-by-organization')">
                            {{ __('Tiempos por Organización') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('reports.finanzas')" :active="request()->routeIs('reports.finanzas')">
                            {{ __('Finanzas') }}
                        </x-responsive-nav-link>
                    </div>
                </details>
            @endcan

            <details class="group" {{ $configActive ? 'open' : '' }}>
                <summary class="flex items-center justify-between px-4 py-2 text-base font-medium text-gray-800 hover:bg-gray-50 cursor-pointer">
                    <span>{{ __('Configuración') }}</span>
                    <svg class="chevron h-5 w-5 text-gray-500 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <div class="pl-4">
                    @can('view inflation')
                        <x-responsive-nav-link :href="route('inflation.index')" :active="request()->routeIs('inflation.*')">
                            {{ __('Inflación') }}
                        </x-responsive-nav-link>
                    @endcan
                    @can('view payment methods')
                        <x-responsive-nav-link :href="route('payment-methods.index')" :active="request()->routeIs('payment-methods.*')">
                            {{ __('Medios de Pago') }}
                        </x-responsive-nav-link>
                    @endcan
                </div>
            </details>
        </div>

        <!-- Responsive Settings Options (Móvil) -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
