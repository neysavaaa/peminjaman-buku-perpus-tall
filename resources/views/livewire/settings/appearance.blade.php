
<section class="w-full space-y-8">

    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">
        {{ __('Appearance settings') }}
    </flux:heading>

    <x-settings.layout
        :heading="__('Appearance')"
        :subheading="__('Update the appearance settings for your account')"
    >

        {{-- APPEARANCE --}}
        <div class="space-y-5">

            <flux:radio.group
                x-data
                variant="segmented"
                x-model="$flux.appearance"
            >
                <flux:radio value="light" icon="sun">
                    {{ __('Light') }}
                </flux:radio>

                <flux:radio value="dark" icon="moon">
                    {{ __('Dark') }}
                </flux:radio>

                <flux:radio value="system" icon="computer-desktop">
                    {{ __('System') }}
                </flux:radio>
            </flux:radio.group>

        </div>

        {{-- LAYOUT SETTINGS: ADMIN ONLY --}}
        @if (auth()->user()?->role === 'admin')

            <flux:separator class="my-8" />

            <div class="space-y-5">

                <div>
                    <flux:heading size="lg">
                        Pengaturan Layout
                    </flux:heading>

                    <flux:text size="sm" class="mt-1">
                        Atur tampilan navigasi aplikasi perpustakaan.
                    </flux:text>
                </div>

                <flux:radio.group
                    wire:model="layout"
                    variant="cards"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                >

                    <flux:radio value="sidebar">
                        <div class="flex flex-col gap-2">
                            <flux:heading size="sm">Sidebar</flux:heading>

                            <flux:text size="xs">
                                Navigasi vertikal di samping halaman.
                            </flux:text>

                            <div class="flex gap-1 rounded-lg border p-2">
                                <div class="w-8 rounded bg-zinc-500 p-2">
                                    <div class="h-2 rounded bg-white"></div>
                                </div>

                                <div class="flex-1 space-y-2 p-1">
                                    <div class="h-2 w-3/4 rounded bg-zinc-400"></div>
                                    <div class="h-2 w-full rounded bg-zinc-300"></div>
                                    <div class="h-2 w-2/3 rounded bg-zinc-300"></div>
                                </div>
                            </div>
                        </div>
                    </flux:radio>

                    <flux:radio value="navbar">
                        <div class="flex flex-col gap-2">
                            <flux:heading size="sm">Navbar</flux:heading>

                            <flux:text size="xs">
                                Navigasi horizontal di bagian atas.
                            </flux:text>

                            <div class="space-y-2 rounded-lg border p-2">
                                <div class="flex gap-1 rounded bg-zinc-500 p-2">
                                    <div class="h-2 w-5 rounded bg-white"></div>
                                    <div class="h-2 w-8 rounded bg-white/70"></div>
                                    <div class="h-2 w-8 rounded bg-white/70"></div>
                                </div>

                                <div class="h-6 rounded bg-zinc-300"></div>
                            </div>
                        </div>
                    </flux:radio>

                </flux:radio.group>

                <div class="flex justify-end">
                    <flux:button
                        variant="primary"
                        wire:click="saveLayout"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="saveLayout">
                            Simpan Pengaturan
                        </span>

                        <span wire:loading wire:target="saveLayout">
                            Menyimpan...
                        </span>
                    </flux:button>
                </div>

            </div>

        @endif

    </x-settings.layout>

</section>
