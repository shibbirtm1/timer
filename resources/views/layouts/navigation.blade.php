<nav x-data="{ open: false }" class="border-b border-line bg-surface-raised">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center text-ink" aria-label="{{ config('app.name', 'Timer') }}">
                    <x-logo class="h-7 w-7" />
                    <span class="sr-only">{{ config('app.name', 'Timer') }}</span>
                </a>

                <div class="hidden items-center gap-6 sm:flex">
                    <x-nav-link :href="route('timer')" :active="request()->routeIs('timer')">
                        {{ __('Timer') }}
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('history.index')" :active="request()->routeIs('history.*')">
                            {{ __('History') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            @auth
                <div class="hidden sm:flex sm:items-center sm:gap-2">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium text-ink-muted transition hover:text-ink">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('settings.edit')">
                                {{ __('Timer settings') }}
                            </x-dropdown-link>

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
            @else
                <div class="hidden items-center gap-2 sm:flex">
                    <x-ui.button variant="ghost" :href="route('login')">{{ __('Log in') }}</x-ui.button>
                    <x-ui.button :href="route('register')">{{ __('Register') }}</x-ui.button>
                </div>
            @endauth

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-ink-muted transition hover:text-ink">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-line bg-surface-raised sm:hidden">
        <div class="space-y-1 pt-2 pb-3">
            <x-responsive-nav-link :href="route('timer')" :active="request()->routeIs('timer')">
                {{ __('Timer') }}
            </x-responsive-nav-link>

            @auth
                <x-responsive-nav-link :href="route('history.index')" :active="request()->routeIs('history.*')">
                    {{ __('History') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <div class="border-t border-line pt-4 pb-3">
            @auth
                <div class="px-4">
                    <div class="text-base font-medium text-ink">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-ink-muted">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('settings.edit')">
                        {{ __('Timer settings') }}
                    </x-responsive-nav-link>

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
            @else
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('login')">{{ __('Log in') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">{{ __('Register') }}</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>
