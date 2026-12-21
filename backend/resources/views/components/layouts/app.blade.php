@props([
    'title' => 'Dashboard Ringkasan',
    'activeNav' => 'dashboard',
    'pendingAiCount' => 4,
    'restaurantName' => 'Ayam Geprek Mas Beni',
    'outletLabel' => 'Outlet Utama',
    'ownerName' => 'Beni',
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — PAK-AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface-variant text-light-on-surface font-sans antialiased">
    @php
        $navItems = [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'dashboard',
                'href' => route('pakai.dashboard'),
            ],
            [
                'key' => 'pos',
                'label' => 'Kasir (POS)',
                'icon' => 'point_of_sale',
                'href' => url('/cuanjujur#pos'),
            ],
            [
                'key' => 'transactions',
                'label' => 'Riwayat & Arus Kas',
                'icon' => 'account_balance_wallet',
                'href' => route('pakai.transactions'),
            ],
            [
                'key' => 'products',
                'label' => 'Produk & Bahan',
                'icon' => 'inventory_2',
                'href' => route('pakai.products'),
            ],
            [
                'key' => 'chat',
                'label' => 'AI Chatbot',
                'icon' => 'auto_awesome',
                'href' => url('/cuanjujur#chat'),
                'badge' => $pendingAiCount,
            ],
            [
                'key' => 'promotions',
                'label' => 'Promo & Bundling',
                'icon' => 'local_offer',
                'href' => url('/cuanjujur#bundles'),
            ],
        ];
        $ownerInitial = strtoupper(mb_substr($ownerName, 0, 1));
    @endphp

    <div class="min-h-screen flex relative">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            id="sidebar-backdrop"
            onclick="toggleMobileSidebar(false)"
            class="fixed inset-0 bg-slate-dark/30 z-30 hidden lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Fixed Left Sidebar (256px / w-64) --}}
        <aside
            id="app-sidebar"
            class="fixed lg:sticky top-0 left-0 z-40 w-64 shrink-0 h-screen bg-light-surface border-r border-light-outline flex flex-col justify-between p-6 -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out motion-reduce:transition-none"
        >
            <div class="flex flex-col gap-6 overflow-y-auto">
                {{-- Top Brand Header --}}
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('pakai.dashboard') }}" class="flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded-lg">
                        <span class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl bg-light-primary text-light-on-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 3H16C17.1046 3 18 3.89543 18 5V21L15 19L12 21L9 19L6 21V5C6 3.89543 5.89543 3 5 3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9 14V11M12 14V9M15 14V12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-ai-indigo text-light-on-tertiary flex items-center justify-center border border-light-surface">
                                <span class="material-symbols-outlined text-[10px]" aria-hidden="true">auto_awesome</span>
                            </span>
                        </span>
                        <span class="text-[20px] leading-7 font-bold tracking-tight text-light-on-surface">PAK-AI</span>
                    </a>
                    <button
                        type="button"
                        onclick="toggleMobileSidebar(false)"
                        aria-label="Tutup navigasi"
                        class="lg:hidden p-1.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-variant cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                {{-- Active Restaurant Card --}}
                <div class="p-3.5 rounded-xl bg-light-surface-variant border border-light-outline flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-lg bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">storefront</span>
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface truncate">{{ $restaurantName }}</span>
                        <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">{{ $outletLabel }}</span>
                    </div>
                </div>

                {{-- Primary Navigation List --}}
                <nav aria-label="Menu Aplikasi" class="flex flex-col gap-1">
                    @foreach ($navItems as $item)
                        @php $isActive = $activeNav === $item['key']; @endphp
                        <a
                            href="{{ $item['href'] }}"
                            @if ($isActive) aria-current="page" @endif
                            class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-[15px] leading-5 font-semibold transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary {{ $isActive ? 'bg-primary-tint text-light-primary border-l-4 border-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-variant hover:text-light-on-surface' }}"
                        >
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if (isset($item['badge']) && $item['badge'] > 0)
                                <span class="px-2 py-0.5 rounded-full bg-light-tertiary text-light-on-tertiary text-[12px] leading-4 font-semibold tabular-nums">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Bottom Owner Card --}}
            <div class="pt-4 border-t border-light-outline flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0 text-[13px] font-semibold">
                        {{ $ownerInitial }}
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface truncate">{{ $ownerName }}</span>
                        <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">Pemilik (Owner)</span>
                    </div>
                </div>
                <a
                    href="{{ url('/cuanjujur') }}"
                    aria-label="Pengaturan Profil Restoran"
                    class="p-1.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-variant hover:text-light-on-surface transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">settings</span>
                </a>
            </div>
        </aside>

        {{-- Main Shell Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top Header Bar --}}
            <header class="sticky top-0 z-20 bg-light-surface border-b border-light-outline px-5 sm:px-8 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        onclick="toggleMobileSidebar(true)"
                        aria-label="Buka navigasi"
                        class="lg:hidden p-2 rounded-lg border border-light-outline text-light-on-surface-variant hover:bg-light-surface-variant cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="text-[20px] leading-7 font-bold tracking-tight text-light-on-surface truncate">
                        {{ $title }}
                    </h1>
                </div>

                @isset($headerActions)
                    <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                        {{ $headerActions }}
                    </div>
                @endisset
            </header>

            {{-- Main Content Area --}}
            <main class="p-5 sm:p-8 flex flex-col gap-6 flex-1">
                {{ $slot }}
            </main>
        </div>

        {{-- Optional Page Drawers / Modals --}}
        @isset($drawers)
            {{ $drawers }}
        @endisset
    </div>

    <script>
        function toggleMobileSidebar(open) {
            var sidebar = document.getElementById('app-sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
