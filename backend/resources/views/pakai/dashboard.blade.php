<x-layouts.app
    title="Dashboard Ringkasan"
    active-nav="dashboard"
    :pending-ai-count="$pendingAiCount"
    :restaurant-name="$restaurantName"
    :owner-name="$ownerName"
>
    <x-slot:headerActions>
        {{-- Search Bar --}}
        <div class="relative hidden md:flex items-center">
            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
            <input
                type="search"
                placeholder="Cari menu, invoice, bahan..."
                aria-label="Cari menu, invoice, bahan"
                class="w-64 lg:w-72 pl-10 pr-4 py-2 rounded-lg bg-light-surface-variant border border-light-outline text-[14px] leading-5 text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
            >
        </div>

        {{-- Notification Bell with Red Dot --}}
        <a
            href="{{ route('pakai.ingredients') }}"
            aria-label="Notifikasi"
            class="relative p-2 rounded-xl bg-light-surface border border-light-outline text-light-on-surface-variant hover:bg-light-surface-variant transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">notifications</span>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-light-error"></span>
        </a>

        {{-- Prominent Emerald CTA Button --}}
        <a
            href="{{ url('/cuanjujur#pos') }}"
            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-lg bg-light-primary text-light-on-primary text-[15px] leading-5 font-semibold hover:bg-emerald-teal-hover active:scale-[0.98] transition-all duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
        >
            + Buka Kasir
        </a>
    </x-slot:headerActions>

    {{-- Top Welcome & Filter Row --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h2 class="text-[24px] leading-8 font-bold tracking-tight text-light-on-surface">
                Selamat Datang, {{ $ownerName }}
            </h2>
            <p class="text-[14px] leading-5 text-light-on-surface-variant">
                Ringkasan operasional &amp; profit {{ $restaurantName }} — {{ $periodLabel }}
            </p>
        </div>

        {{-- Segmented Time Filter --}}
        <div role="group" aria-label="Filter rentang waktu" class="inline-flex flex-wrap items-center gap-1 p-1 rounded-xl bg-light-surface border border-light-outline">
            @foreach (['Hari Ini', '7 Hari', 'Bulan Ini', 'Pilih Tanggal'] as $filter)
                @php $isDefault = $filter === 'Bulan Ini'; @endphp
                <button
                    type="button"
                    onclick="selectTimeFilter(this)"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13px] leading-[18px] font-semibold transition-colors duration-150 cursor-pointer {{ $isDefault ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}"
                >
                    @if ($filter === 'Pilih Tanggal')
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">calendar_today</span>
                    @endif
                    <span>{{ $filter }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- ROW 1: 4 EQUAL KPI SUMMARY CARDS --}}
    <section aria-label="Ringkasan Metrik Utama" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        @foreach ($kpis as $kpi)
            <article class="h-full bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col justify-between gap-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface-variant">{{ $kpi['label'] }}</span>
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $kpi['icon_bg'] }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $kpi['icon'] }}</span>
                    </span>
                </div>
                <span class="text-[24px] leading-8 font-bold tracking-tight text-light-on-surface tabular-nums">{{ $kpi['value'] }}</span>
                @if (!empty($kpi['badge']))
                    <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold tabular-nums {{ $kpi['badge_bg'] }}">
                        {{ $kpi['badge'] }}
                    </span>
                @else
                    <span class="text-[14px] leading-5 text-light-on-surface-variant tabular-nums">{{ $kpi['subtext'] }}</span>
                @endif
            </article>
        @endforeach
    </section>

    {{-- ROW 2: 8/4 SPLIT GRID --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        {{-- Left (8 cols): Dual-Area Cashflow Chart --}}
        <article class="lg:col-span-8 bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col justify-between gap-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-[18px] leading-[26px] font-semibold tracking-tight text-light-on-surface">
                        Arus Kas Masuk vs Kas Keluar (30 Hari)
                    </h3>
                    <p class="text-[14px] leading-5 text-light-on-surface-variant">
                        Perbandingan harian pendapatan kasir dan belanja operasional
                    </p>
                </div>
                <div class="flex items-center gap-6">
                    <span class="inline-flex items-center gap-1.5 text-[12px] leading-4 font-semibold text-light-on-surface">
                        <span class="w-2.5 h-2.5 rounded-full bg-light-primary"></span>
                        Kas Masuk
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[12px] leading-4 font-semibold text-light-on-surface">
                        <span class="w-2.5 h-2.5 rounded-full bg-light-error"></span>
                        Kas Keluar
                    </span>
                </div>
            </div>

            {{-- Chart + Tooltip Container --}}
            <div class="relative pt-2">
                <div class="hidden sm:flex flex-col gap-1 bg-light-surface border border-light-outline rounded-xl p-3 shadow-sm w-56 mb-2 ml-auto">
                    <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">14 Des 2026</span>
                    <div class="flex items-center justify-between text-[12px] leading-4 font-semibold">
                        <span class="text-light-primary">Kas Masuk</span>
                        <span class="text-light-on-surface tabular-nums">Rp 845.000</span>
                    </div>
                    <div class="flex items-center justify-between text-[12px] leading-4 font-semibold">
                        <span class="text-light-error">Kas Keluar</span>
                        <span class="text-light-on-surface tabular-nums">Rp 410.000</span>
                    </div>
                </div>

                <svg viewBox="0 0 680 180" class="w-full h-44" role="img" aria-label="Grafik Arus Kas Masuk vs Kas Keluar 30 Hari">
                    <defs>
                        <linearGradient id="inflowGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#0F766E" stop-opacity="0.22" />
                            <stop offset="100%" stop-color="#0F766E" stop-opacity="0.01" />
                        </linearGradient>
                        <linearGradient id="outflowGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#BA1A1A" stop-opacity="0.14" />
                            <stop offset="100%" stop-color="#BA1A1A" stop-opacity="0.01" />
                        </linearGradient>
                    </defs>
                    <line x1="0" y1="30" x2="680" y2="30" stroke="#E2E8F0" stroke-dasharray="4 4" />
                    <line x1="0" y1="80" x2="680" y2="80" stroke="#E2E8F0" stroke-dasharray="4 4" />
                    <line x1="0" y1="130" x2="680" y2="130" stroke="#E2E8F0" stroke-dasharray="4 4" />
                    <path d="M12 124 C70 112, 110 88, 170 92 C230 96, 270 64, 330 68 C390 72, 440 44, 500 38 C560 32, 610 22, 668 18 L668 165 L12 165 Z" fill="url(#inflowGrad)" />
                    <path d="M12 124 C70 112, 110 88, 170 92 C230 96, 270 64, 330 68 C390 72, 440 44, 500 38 C560 32, 610 22, 668 18" fill="none" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M12 146 C70 142, 110 132, 170 136 C230 140, 270 120, 330 124 C390 128, 440 108, 500 104 C560 100, 610 96, 668 92 L668 165 L12 165 Z" fill="url(#outflowGrad)" />
                    <path d="M12 146 C70 142, 110 132, 170 136 C230 140, 270 120, 330 124 C390 128, 440 108, 500 104 C560 100, 610 96, 668 92" fill="none" stroke="#BA1A1A" stroke-width="2" stroke-linecap="round" />
                    <line x1="500" y1="18" x2="500" y2="165" stroke="#CBD5E1" stroke-dasharray="3 3" />
                    <circle cx="500" cy="38" r="5" fill="#0F766E" stroke="#FFFFFF" stroke-width="2" />
                    <circle cx="500" cy="104" r="4.5" fill="#BA1A1A" stroke="#FFFFFF" stroke-width="2" />
                </svg>

                <div class="flex items-center justify-between text-[12px] leading-4 font-semibold text-light-on-surface-variant pt-1 tabular-nums">
                    <span>1 Des</span>
                    <span>7 Des</span>
                    <span class="text-light-on-surface">14 Des</span>
                    <span>21 Des</span>
                    <span>30 Des</span>
                </div>
            </div>
        </article>

        {{-- Right (4 cols): Flagship AI Highlight Card --}}
        <article class="lg:col-span-4 bg-light-surface border border-ai-indigo rounded-2xl overflow-hidden flex flex-col justify-between">
            <div class="bg-light-tertiary-container px-6 py-4 border-b border-tertiary-border flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-light-tertiary" aria-hidden="true">auto_awesome</span>
                <h3 class="text-[15px] leading-5 font-semibold text-light-on-tertiary-container">
                    Rekomendasi AI Menunggu Persetujuan
                </h3>
            </div>

            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-3.5 py-1 rounded-full bg-light-tertiary-container text-light-on-tertiary-container border border-tertiary-border text-[12px] leading-4 font-semibold tabular-nums">
                        {{ $pendingAiCount }} / 5 Slot Pending
                    </span>
                    <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">Diperbarui hari ini</span>
                </div>

                <div class="divide-y divide-light-outline border border-light-outline rounded-xl bg-light-surface-variant">
                    @foreach ($aiPreviews as $preview)
                        <div class="p-3.5 flex flex-col gap-1">
                            <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface">{{ $preview['title'] }}</span>
                            <span class="text-[12px] leading-4 font-semibold text-light-primary tabular-nums">{{ $preview['impact'] }}</span>
                        </div>
                    @endforeach
                </div>

                <a
                    href="{{ url('/cuanjujur#chat') }}"
                    class="w-full inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-lg bg-gradient-to-r from-ai-indigo to-emerald-teal text-light-on-primary text-[15px] leading-5 font-semibold hover:opacity-95 active:scale-[0.98] transition-all duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ai-indigo"
                >
                    <span>Tinjau di AI Chatbot</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </article>
    </section>

    {{-- ROW 3: 3 EQUAL CARDS --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        {{-- Card 1: Performa Menu Bulan Ini --}}
        <article class="h-full bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col justify-between gap-4">
            <div class="flex flex-col gap-2.5">
                <h3 class="text-[18px] leading-[26px] font-semibold tracking-tight text-light-on-surface">
                    Performa Menu Bulan Ini
                </h3>
                <div class="inline-flex w-fit p-1 rounded-full bg-light-surface-variant border border-light-outline">
                    <button
                        id="btn-best"
                        type="button"
                        onclick="toggleMenuPerf('best')"
                        class="px-3.5 py-1 rounded-full bg-light-primary text-light-on-primary text-[12px] leading-4 font-semibold cursor-pointer transition-colors duration-150"
                    >
                        Best Seller
                    </button>
                    <button
                        id="btn-worst"
                        type="button"
                        onclick="toggleMenuPerf('worst')"
                        class="px-3.5 py-1 rounded-full text-light-on-surface-variant text-[12px] leading-4 font-semibold cursor-pointer transition-colors duration-150"
                    >
                        Worst Seller
                    </button>
                </div>
            </div>

            <div id="list-best" class="flex flex-col gap-3.5">
                @foreach ($bestSellers as $item)
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] leading-5 text-light-on-surface">{{ $item['name'] }}</span>
                            <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface tabular-nums">{{ $item['qty'] }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-light-surface-variant overflow-hidden">
                            <div class="h-full rounded-full bg-light-primary" style="width: {{ $item['pct'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="list-worst" class="hidden flex flex-col gap-3.5">
                @foreach ($worstSellers as $item)
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] leading-5 text-light-on-surface">{{ $item['name'] }}</span>
                            <span class="text-[13px] leading-[18px] font-semibold text-light-on-secondary-container tabular-nums">{{ $item['qty'] }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-light-surface-variant overflow-hidden">
                            <div class="h-full rounded-full bg-warm-orange" style="width: {{ $item['pct'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        {{-- Card 2: Peringatan Bahan Baku --}}
        <article class="h-full bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-[18px] leading-[26px] font-semibold tracking-tight text-light-on-surface">
                    Peringatan Bahan Baku
                </h3>
                <span class="material-symbols-outlined text-[20px] text-warm-orange" aria-hidden="true">warning</span>
            </div>

            <div class="divide-y divide-light-outline border border-light-outline rounded-xl bg-light-surface-variant">
                @foreach ($ingredientAlerts as $alert)
                    <div class="p-3.5 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface">{{ $alert['name'] }}</span>
                        <span class="px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold tabular-nums shrink-0 {{ $alert['badge_bg'] }}">
                            {{ $alert['badge'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <a
                href="{{ route('pakai.ingredients') }}"
                class="inline-flex items-center gap-1.5 text-[13px] leading-[18px] font-semibold text-light-primary hover:text-emerald-teal-hover transition-colors duration-150"
            >
                <span>Kelola Stok &amp; Resep</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </a>
        </article>

        {{-- Card 3: Transaksi Kasir Terbaru --}}
        <article class="h-full bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-[18px] leading-[26px] font-semibold tracking-tight text-light-on-surface">
                    Transaksi Kasir Terbaru
                </h3>
                <span class="material-symbols-outlined text-[20px] text-light-primary" aria-hidden="true">receipt</span>
            </div>

            <div class="divide-y divide-light-outline">
                @foreach ($recentSales as $sale)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="flex flex-col">
                            <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface tabular-nums">{{ $sale['short_invoice'] }}</span>
                            <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant tabular-nums">{{ $sale['meta'] }}</span>
                        </div>
                        <span class="text-[15px] leading-5 font-semibold text-light-on-surface tabular-nums">{{ $sale['total'] }}</span>
                    </div>
                @endforeach
            </div>

            <a
                href="{{ route('pakai.transactions') }}"
                class="inline-flex items-center gap-1.5 text-[13px] leading-[18px] font-semibold text-light-primary hover:text-emerald-teal-hover transition-colors duration-150"
            >
                <span>Lihat Semua Riwayat →</span>
            </a>
        </article>
    </section>

    @push('scripts')
        <script>
            function selectTimeFilter(btn) {
                var group = btn.parentElement;
                if (!group) return;
                var buttons = group.querySelectorAll('button');
                for (var i = 0; i < buttons.length; i++) {
                    buttons[i].className = 'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13px] leading-[18px] font-semibold transition-colors duration-150 cursor-pointer text-light-on-surface-variant hover:text-light-on-surface';
                }
                btn.className = 'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13px] leading-[18px] font-semibold transition-colors duration-150 cursor-pointer bg-light-primary text-light-on-primary';
            }

            function toggleMenuPerf(mode) {
                var btnBest = document.getElementById('btn-best');
                var btnWorst = document.getElementById('btn-worst');
                var listBest = document.getElementById('list-best');
                var listWorst = document.getElementById('list-worst');
                if (!btnBest || !btnWorst || !listBest || !listWorst) return;
                if (mode === 'best') {
                    btnBest.className = 'px-3.5 py-1 rounded-full bg-light-primary text-light-on-primary text-[12px] leading-4 font-semibold cursor-pointer transition-colors duration-150';
                    btnWorst.className = 'px-3.5 py-1 rounded-full text-light-on-surface-variant text-[12px] leading-4 font-semibold cursor-pointer transition-colors duration-150';
                    listBest.classList.remove('hidden');
                    listWorst.classList.add('hidden');
                } else {
                    btnWorst.className = 'px-3.5 py-1 rounded-full bg-light-primary text-light-on-primary text-[12px] leading-4 font-semibold cursor-pointer transition-colors duration-150';
                    btnBest.className = 'px-3.5 py-1 rounded-full text-light-on-surface-variant text-[12px] leading-4 font-semibold cursor-pointer transition-colors duration-150';
                    listWorst.classList.remove('hidden');
                    listBest.classList.add('hidden');
                }
            }
        </script>
    @endpush
</x-layouts.app>
