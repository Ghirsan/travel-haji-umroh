@php
    $user = auth()->user();
    $pendingPaymentsCount = $user?->isAdmin()
        ? \App\Models\Payment::query()->where('status', \App\Enums\PaymentStatus::Pending)->count()
        : 0;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-alabaster dark:bg-zinc-900">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-950">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ $user?->portalRoute() ?? route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @if ($user?->isAdmin())
                    <flux:sidebar.group heading="Admin Travel" class="grid">
                        <flux:sidebar.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                            Dashboard Admin
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="briefcase" :href="route('admin.packages')" :current="request()->routeIs('admin.packages')" wire:navigate>
                            Paket &amp; Kloter
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('admin.manifest')" :current="request()->routeIs('admin.manifest')" wire:navigate>
                            Manifest Jamaah
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="credit-card" :href="route('admin.payments')" :current="request()->routeIs('admin.payments')" :badge="$pendingPaymentsCount > 0 ? (string) $pendingPaymentsCount : null" wire:navigate>
                            Verifikasi Pembayaran
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="user-group" :href="route('admin.agents')" :current="request()->routeIs('admin.agents')" wire:navigate>
                            Mitra &amp; Komisi
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @elseif ($user?->isMitra())
                    <flux:sidebar.group heading="Portal Mitra" class="grid">
                        <flux:sidebar.item icon="home" :href="route('mitra.dashboard')" :current="request()->routeIs('mitra.dashboard')" wire:navigate>
                            Dashboard Mitra
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('mitra.referrals')" :current="request()->routeIs('mitra.referrals')" wire:navigate>
                            Jamaah Referral
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @else
                    <flux:sidebar.group heading="Portal Jamaah" class="grid">
                        <flux:sidebar.item icon="home" :href="route('jamaah.dashboard')" :current="request()->routeIs('jamaah.dashboard')" wire:navigate>
                            Ibadah &amp; Pembayaran
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="magnifying-glass" :href="route('packages.index')">
                            Cari Paket Baru
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-check" :href="route('booking.track')">
                            Cek Status Booking
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="globe-alt" :href="route('home')">
                    Website Publik
                </flux:sidebar.item>
                <flux:sidebar.item icon="cog" :href="route('profile.edit')" wire:navigate>
                    Pengaturan Akun
                </flux:sidebar.item>
            </flux:sidebar.nav>

            @if ($user)
                <x-desktop-user-menu class="hidden lg:block" :name="$user->name" />
            @endif
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            @if ($user)
                <flux:dropdown position="top" align="end">
                    <flux:profile
                        :initials="$user->initials()"
                        icon-trailing="chevron-down"
                    />

                    <flux:menu>
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <flux:avatar
                                        :name="$user->name"
                                        :initials="$user->initials()"
                                    />

                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <flux:heading class="truncate">{{ $user->name }}</flux:heading>
                                        <flux:text class="truncate">{{ $user->email }}</flux:text>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                                Pengaturan Akun
                            </flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item
                                as="button"
                                type="submit"
                                icon="arrow-right-start-on-rectangle"
                                class="w-full cursor-pointer"
                                data-test="logout-button"
                            >
                                Keluar
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @endif
        </flux:header>

        {{ $slot }}

        <livewire:demo.role-switcher />

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
