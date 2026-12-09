<div>
    @if (config('travel.demo_mode'))
        <div x-data="{ open: false }" class="fixed bottom-4 left-4 z-50">
            <div
                x-show="open"
                x-transition
                x-cloak
                class="mb-2 w-72 rounded-2xl border border-emerald-900/15 bg-white/95 p-3 shadow-2xl backdrop-blur-md dark:border-zinc-700 dark:bg-zinc-900/95"
            >
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-400">
                        Demo Mode Switcher
                    </span>
                    <button type="button" @click="open = false" class="text-xs text-zinc-400 hover:text-zinc-600">
                        Tutup
                    </button>
                </div>
                <p class="mb-3 text-xs text-zinc-500 dark:text-zinc-400">
                    Pindah peran 1-klik untuk presentasi klien:
                </p>
                <div class="grid grid-cols-2 gap-1.5">
                    <button
                        type="button"
                        wire:click="switchTo('guest')"
                        class="rounded-lg border px-2.5 py-1.5 text-left text-xs font-medium transition {{ auth()->guest() ? 'border-emerald-700 bg-emerald-50 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-200' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800' }}"
                    >
                        Pengunjung
                    </button>
                    <button
                        type="button"
                        wire:click="switchTo('jamaah')"
                        class="rounded-lg border px-2.5 py-1.5 text-left text-xs font-medium transition {{ auth()->user()?->isJamaah() ? 'border-emerald-700 bg-emerald-50 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-200' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800' }}"
                    >
                        Jamaah
                    </button>
                    <button
                        type="button"
                        wire:click="switchTo('mitra')"
                        class="rounded-lg border px-2.5 py-1.5 text-left text-xs font-medium transition {{ auth()->user()?->isMitra() ? 'border-amber-600 bg-amber-50 text-amber-900 dark:bg-amber-950 dark:text-amber-200' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800' }}"
                    >
                        Mitra / Agen
                    </button>
                    <button
                        type="button"
                        wire:click="switchTo('admin')"
                        class="rounded-lg border px-2.5 py-1.5 text-left text-xs font-medium transition {{ auth()->user()?->isAdmin() ? 'border-purple-700 bg-purple-50 text-purple-900 dark:bg-purple-950 dark:text-purple-200' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800' }}"
                    >
                        Admin Travel
                    </button>
                </div>
            </div>

            <button
                type="button"
                @click="open = !open"
                class="flex items-center gap-2 rounded-full border border-emerald-800/20 bg-emerald-900 px-3.5 py-2 text-xs font-semibold text-white shadow-lg transition hover:bg-emerald-800"
            >
                <span class="size-2 rounded-full bg-amber-400"></span>
                <span>
                    Demo:
                    @auth
                        {{ auth()->user()->role->label() }}
                    @else
                        Pengunjung
                    @endauth
                </span>
            </button>
        </div>
    @endif
</div>
